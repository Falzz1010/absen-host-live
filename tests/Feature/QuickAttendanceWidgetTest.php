<?php

namespace Tests\Feature;

use App\Filament\Host\Widgets\QuickAttendanceWidget;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class QuickAttendanceWidgetTest extends TestCase
{
    use RefreshDatabase;

    private User $hostUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Create Spatie roles required
        Role::create(['name' => 'host']);
        Role::create(['name' => 'admin']);

        // Create Host User
        $this->hostUser = User::create([
            'name' => 'Test Host',
            'email' => 'host@example.com',
            'password' => bcrypt('password'),
            'role' => 'host',
            'shift' => 'malam',
            'join_date' => now()->subMonths(3),
        ]);
        $this->hostUser->assignRole('host');
    }

    public function test_host_cannot_check_in_without_schedule(): void
    {
        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            ->call('checkIn', -6.2088, 106.8456)
            ->assertNotDispatched('attendance-updated');

        $this->assertDatabaseEmpty('attendances');
    }

    public function test_host_cannot_check_in_outside_window(): void
    {
        // Schedule is from 18:00 to 00:00 (malam)
        // Set current time to 12:00 (too early, allowed start is 17:30)
        Carbon::setTestNow(Carbon::today()->setTime(12, 0, 0));

        Schedule::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'shift' => 'malam',
            'start_time' => '18:00',
            'end_time' => '23:59',
        ]);

        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            ->call('checkIn', -6.2088, 106.8456)
            ->assertNotDispatched('attendance-updated');

        $this->assertDatabaseEmpty('attendances');
    }

    public function test_host_cannot_check_in_without_gps(): void
    {
        // Set current time to 18:00 (inside window)
        Carbon::setTestNow(Carbon::today()->setTime(18, 0, 0));

        Schedule::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'shift' => 'malam',
            'start_time' => '18:00',
            'end_time' => '23:59',
        ]);

        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            // Latitude and longitude are null or 0
            ->call('checkIn', null, null)
            ->assertNotDispatched('attendance-updated');

        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            ->call('checkIn', 0, 0)
            ->assertNotDispatched('attendance-updated');

        $this->assertDatabaseEmpty('attendances');
    }

    public function test_host_can_check_in_successfully_within_window_with_gps(): void
    {
        // Set current time to 18:00
        Carbon::setTestNow(Carbon::today()->setTime(18, 0, 0));

        Schedule::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'shift' => 'malam',
            'start_time' => '18:00',
            'end_time' => '23:59',
        ]);

        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            ->call('checkIn', -6.2088, 106.8456)
            ->assertDispatched('attendance-updated');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->hostUser->id,
            'date' => today()->format('Y-m-d 00:00:00'),
            'status' => 'hadir',
            'latitude_in' => -6.2088,
            'longitude_in' => 106.8456,
        ]);
    }

    public function test_host_check_in_late(): void
    {
        // Set current time to 18:20 (more than 15 mins late)
        Carbon::setTestNow(Carbon::today()->setTime(18, 20, 0));

        Schedule::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'shift' => 'malam',
            'start_time' => '18:00',
            'end_time' => '23:59',
        ]);

        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            ->call('checkIn', -6.2088, 106.8456)
            ->assertDispatched('attendance-updated');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->hostUser->id,
            'date' => today()->format('Y-m-d 00:00:00'),
            'status' => 'telat',
        ]);
    }

    public function test_host_cannot_check_in_twice(): void
    {
        Carbon::setTestNow(Carbon::today()->setTime(18, 0, 0));

        Schedule::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'shift' => 'malam',
            'start_time' => '18:00',
            'end_time' => '23:59',
        ]);

        // Create first check-in
        Attendance::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'check_in' => now(),
            'status' => 'hadir',
            'latitude_in' => -6.2088,
            'longitude_in' => 106.8456,
        ]);

        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            ->call('checkIn', -6.2088, 106.8456)
            ->assertNotDispatched('attendance-updated');
    }

    public function test_host_cannot_check_out_without_check_in(): void
    {
        Carbon::setTestNow(Carbon::today()->setTime(22, 0, 0));

        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            ->call('checkOut', -6.2088, 106.8456)
            ->assertNotDispatched('attendance-updated');
    }

    public function test_host_cannot_check_out_without_gps(): void
    {
        Carbon::setTestNow(Carbon::today()->setTime(18, 0, 0));

        Schedule::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'shift' => 'malam',
            'start_time' => '18:00',
            'end_time' => '23:59',
        ]);

        // Create first check-in
        $attendance = Attendance::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'check_in' => now(),
            'status' => 'hadir',
            'latitude_in' => -6.2088,
            'longitude_in' => 106.8456,
        ]);

        Carbon::setTestNow(Carbon::today()->setTime(22, 0, 0));

        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            ->call('checkOut', null, null)
            ->assertNotDispatched('attendance-updated');

        $this->assertNull($attendance->fresh()->check_out);
    }

    public function test_host_can_check_out_successfully_with_gps(): void
    {
        Carbon::setTestNow(Carbon::today()->setTime(18, 0, 0));

        Schedule::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'shift' => 'malam',
            'start_time' => '18:00',
            'end_time' => '23:59',
        ]);

        // Create first check-in
        $attendance = Attendance::create([
            'user_id' => $this->hostUser->id,
            'date' => today(),
            'check_in' => now(),
            'status' => 'hadir',
            'latitude_in' => -6.2088,
            'longitude_in' => 106.8456,
        ]);

        Carbon::setTestNow(Carbon::today()->setTime(22, 0, 0));

        Livewire::actingAs($this->hostUser)
            ->test(QuickAttendanceWidget::class)
            ->call('checkOut', -6.2088, 106.8456)
            ->assertDispatched('attendance-updated');

        $attendance->refresh();
        $this->assertNotNull($attendance->check_out);
        $this->assertEquals(-6.2088, $attendance->latitude_out);
        $this->assertEquals(106.8456, $attendance->longitude_out);
    }
}
