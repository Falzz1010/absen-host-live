<x-filament-widgets::widget>
    <x-filament::section>
        <div class="space-y-4" wire:poll.15s>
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
            </div>            @if(!$schedule)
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
                <div 
                    x-data="{
                        isLoading: false,
                        gpsError: '',
                        performAbsen(type) {
                            this.isLoading = true;
                            this.gpsError = '';
                            
                            if (!navigator.geolocation) {
                                this.gpsError = 'Browser Anda tidak mendukung deteksi lokasi (GPS).';
                                this.isLoading = false;
                                return;
                            }

                            navigator.geolocation.getCurrentPosition(
                                (position) => {
                                    const lat = position.coords.latitude;
                                    const lng = position.coords.longitude;
                                    
                                    if (type === 'in') {
                                        $wire.checkIn(lat, lng).then(() => {
                                            this.isLoading = false;
                                        });
                                    } else {
                                        $wire.checkOut(lat, lng).then(() => {
                                            this.isLoading = false;
                                        });
                                    }
                                },
                                (error) => {
                                    this.isLoading = false;
                                    let msg = 'Gagal mendeteksi lokasi GPS Anda.';
                                    if (error.code === error.PERMISSION_DENIED) {
                                        msg = 'Akses GPS ditolak. Anda wajib memberikan izin lokasi di browser Anda untuk dapat melakukan absensi.';
                                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                                        msg = 'Lokasi GPS tidak tersedia saat ini. Periksa koneksi GPS/internet Anda.';
                                    } else if (error.code === error.TIMEOUT) {
                                        msg = 'Deteksi lokasi timeout. Silakan coba lagi.';
                                    }
                                    this.gpsError = msg;
                                },
                                {
                                    enableHighAccuracy: true,
                                    timeout: 10000,
                                    maximumAge: 0
                                }
                            );
                        }
                    }"
                    class="space-y-4"
                >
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

                    <!-- Notice Error GPS -->
                    <div x-show="gpsError" x-transition class="p-3 bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-900/30 rounded-lg text-sm text-red-800 dark:text-red-400 flex items-start space-x-2">
                        <x-filament::icon 
                            icon="heroicon-o-exclamation-circle" 
                            class="w-5 h-5 text-red-600 dark:text-red-400 flex-shrink-0 mt-0.5"
                        />
                        <div>
                            <p class="font-semibold">Keamanan Absensi: GPS Wajib Aktif</p>
                            <p class="mt-0.5 text-xs text-red-700 dark:text-red-400" x-text="gpsError"></p>
                        </div>
                    </div>

                    @php
                        $withinWindow = $this->isWithinCheckInWindow();
                        $timeMessage = $this->getTimeWindowMessage();
                    @endphp

                    {{-- Info waktu check-in jika belum check-in --}}
                    @if((!$today || !$today->check_in) && $timeMessage)
                        <div class="p-3 rounded-lg flex items-start space-x-2
                            {{ $withinWindow ? 'bg-green-50 dark:bg-green-900/10 border border-green-200 dark:border-green-900/30 text-green-800 dark:text-green-400' : 'bg-amber-50 dark:bg-amber-900/10 border border-amber-200 dark:border-amber-900/30 text-amber-800 dark:text-amber-400' }}"
                        >
                            <x-filament::icon 
                                icon="{{ $withinWindow ? 'heroicon-o-clock' : 'heroicon-o-exclamation-triangle' }}" 
                                class="w-5 h-5 flex-shrink-0 mt-0.5 {{ $withinWindow ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400' }}"
                            />
                            <div>
                                <p class="font-semibold text-sm">{{ $withinWindow ? 'Waktu Check-In Aktif' : 'Di Luar Waktu Absensi' }}</p>
                                <p class="mt-0.5 text-xs">{{ $timeMessage }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Info jam check-in yang diperbolehkan --}}
                    @if((!$today || !$today->check_in) && $schedule->start_time && $schedule->end_time)
                        <div class="p-2 bg-gray-50 dark:bg-gray-800 rounded-lg text-center">
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                🕐 Waktu check-in: <span class="font-semibold">{{ \Carbon\Carbon::parse($schedule->start_time)->subMinutes(30)->format('H:i') }}</span> s/d <span class="font-semibold">{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</span>
                            </p>
                        </div>
                    @endif

                    <!-- Tombol Aksi -->
                    <div class="flex gap-3">
                        @if(!$today || !$today->check_in)
                            @if($withinWindow)
                                <x-filament::button 
                                    @click="performAbsen('in')"
                                    color="success"
                                    icon="heroicon-o-arrow-right-on-rectangle"
                                    size="lg"
                                    class="flex-1"
                                    x-bind:disabled="isLoading"
                                >
                                    <span x-show="!isLoading">Check In Sekarang</span>
                                    <span x-show="isLoading" class="flex items-center justify-center space-x-2">
                                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Mendapatkan GPS Presisi...</span>
                                    </span>
                                </x-filament::button>
                            @else
                                <x-filament::button 
                                    color="gray"
                                    icon="heroicon-o-lock-closed"
                                    size="lg"
                                    class="flex-1"
                                    disabled
                                >
                                    Check In Belum Tersedia
                                </x-filament::button>
                            @endif
                        @elseif(!$today->check_out)
                            <x-filament::button 
                                @click="performAbsen('out')"
                                color="primary"
                                icon="heroicon-o-arrow-left-on-rectangle"
                                size="lg"
                                class="flex-1"
                                x-bind:disabled="isLoading"
                            >
                                <span x-show="!isLoading">Check Out Sekarang</span>
                                <span x-show="isLoading" class="flex items-center justify-center space-x-2">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>Mendapatkan GPS Presisi...</span>
                                </span>
                            </x-filament::button>
                        @else
                            <div class="flex-1 p-4 bg-green-50 dark:bg-green-900/20 rounded-lg text-center">
                                <p class="text-green-700 dark:text-green-400 font-medium">
                                    ✓ Absensi hari ini sudah lengkap
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

