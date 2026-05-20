<x-filament-widgets::widget>
    <div class="relative overflow-hidden bg-white dark:bg-gradient-to-br dark:from-amber-600 dark:to-amber-800 rounded-xl shadow-lg border-2 border-amber-200 dark:border-transparent">
        <!-- Background Pattern (only visible in dark mode) -->
        <div class="absolute inset-0 opacity-10 hidden dark:block">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white"></div>
            <div class="absolute -left-10 -bottom-10 h-40 w-40 rounded-full bg-white"></div>
        </div>
        
        <!-- Content -->
        <div class="relative p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="text-6xl">{{ $this->getIcon() }}</div>
                    <div class="text-gray-900 dark:text-white">
                        <h2 class="text-3xl font-bold mb-1">
                            {{ $this->getGreeting() }}, {{ auth()->user()->name }}!
                        </h2>
                        <p class="text-lg text-gray-600 dark:text-white/90" x-data x-init="
                            setInterval(() => {
                                $el.textContent = new Date().toLocaleString('id-ID', { 
                                    weekday: 'long', 
                                    day: 'numeric',
                                    month: 'long', 
                                    year: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    second: '2-digit'
                                });
                            }, 1000);
                        ">
                            {{ now()->isoFormat('dddd, D MMMM YYYY HH:mm:ss') }}
                        </p>
                    </div>
                </div>
                <div class="hidden md:block bg-amber-100 dark:bg-white/20 backdrop-blur-sm rounded-lg px-5 py-3">
                    <p class="text-xs text-amber-600 dark:text-white/80 uppercase tracking-wide mb-1">Role</p>
                    <p class="text-xl font-bold text-amber-700 dark:text-white">
                        @if(auth()->user()->hasRole('Super Admin'))
                            Super Admin
                        @else
                            Admin
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
