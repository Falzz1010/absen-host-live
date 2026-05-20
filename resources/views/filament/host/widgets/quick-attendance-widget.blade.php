<x-filament-widgets::widget>
    <x-filament::section>
        <div class="space-y-4">
            @php
                $today = $this->getTodayAttendance();
                $schedule = $this->getTodaySchedule();
            @endphp

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold">Absensi Hari Ini</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ now()->isoFormat('dddd, D MMMM YYYY') }}
                    </p>
                </div>
                
                @if($schedule)
                    <div class="text-right">
                        <p class="text-sm font-medium">Jadwal Shift: {{ ucfirst($schedule->shift) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                        </p>
                    </div>
                @else
                    <div class="text-right">
                        <p class="text-sm font-semibold text-red-600 dark:text-red-400">⚠️ Tidak ada jadwal hari ini</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Hubungi admin untuk dijadwalkan</p>
                    </div>
                @endif
            </div>

            @if(!$schedule)
                <!-- Peringatan Tidak Ada Jadwal -->
                <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                    <div class="flex items-start space-x-3">
                        <x-filament::icon 
                            icon="heroicon-o-exclamation-triangle" 
                            class="w-6 h-6 text-red-600 dark:text-red-400 flex-shrink-0 mt-0.5"
                        />
                        <div>
                            <p class="font-semibold text-red-800 dark:text-red-300">Anda Belum Dijadwalkan</p>
                            <p class="text-sm text-red-700 dark:text-red-400 mt-1">
                                Admin belum membuat jadwal kerja untuk Anda hari ini. 
                                Silakan hubungi admin untuk mendapatkan jadwal kerja.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Status Check In -->
                    <div class="p-4 rounded-lg {{ $today && $today->check_in ? 'bg-green-50 dark:bg-green-900/20' : 'bg-gray-50 dark:bg-gray-800' }}">
                        <div class="flex items-center space-x-2">
                            <x-filament::icon 
                                icon="heroicon-o-arrow-right-on-rectangle" 
                                class="w-5 h-5 {{ $today && $today->check_in ? 'text-green-600 dark:text-green-400' : 'text-gray-400' }}"
                            />
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Check In</p>
                                <p class="text-sm font-semibold">
                                    {{ $today && $today->check_in ? \Carbon\Carbon::parse($today->check_in)->format('H:i') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Check Out -->
                    <div class="p-4 rounded-lg {{ $today && $today->check_out ? 'bg-blue-50 dark:bg-blue-900/20' : 'bg-gray-50 dark:bg-gray-800' }}">
                        <div class="flex items-center space-x-2">
                            <x-filament::icon 
                                icon="heroicon-o-arrow-left-on-rectangle" 
                                class="w-5 h-5 {{ $today && $today->check_out ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400' }}"
                            />
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Check Out</p>
                                <p class="text-sm font-semibold">
                                    {{ $today && $today->check_out ? \Carbon\Carbon::parse($today->check_out)->format('H:i') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Kehadiran -->
                    <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-800">
                        <div class="flex items-center space-x-2">
                            <x-filament::icon 
                                icon="heroicon-o-check-circle" 
                                class="w-5 h-5 text-gray-400"
                            />
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Status</p>
                                <p class="text-sm font-semibold">
                                    @if($today)
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium
                                            {{ $today->status === 'hadir' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : '' }}
                                            {{ $today->status === 'telat' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' : '' }}
                                            {{ $today->status === 'izin' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400' : '' }}
                                            {{ $today->status === 'cuti' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' : '' }}
                                        ">
                                            {{ ucfirst($today->status) }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex gap-3">
                    @if(!$today || !$today->check_in)
                        <x-filament::button 
                            wire:click="checkIn"
                            color="success"
                            icon="heroicon-o-arrow-right-on-rectangle"
                            size="lg"
                            class="flex-1"
                        >
                            Check In Sekarang
                        </x-filament::button>
                    @elseif(!$today->check_out)
                        <x-filament::button 
                            wire:click="checkOut"
                            color="primary"
                            icon="heroicon-o-arrow-left-on-rectangle"
                            size="lg"
                            class="flex-1"
                        >
                            Check Out Sekarang
                        </x-filament::button>
                    @else
                        <div class="flex-1 p-4 bg-green-50 dark:bg-green-900/20 rounded-lg text-center">
                            <p class="text-green-700 dark:text-green-400 font-medium">
                                ✓ Absensi hari ini sudah lengkap
                            </p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
