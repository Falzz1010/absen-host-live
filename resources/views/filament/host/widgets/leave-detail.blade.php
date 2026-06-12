<div class="space-y-4">
    <div class="grid grid-cols-2 gap-4">
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Jenis</p>
            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                {{ ucfirst($record->type) }}
            </p>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
            <p class="mt-1">
                <span @class([
                    'inline-flex items-center gap-1 px-2 py-1 text-sm font-medium rounded-md',
                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' => $record->status === 'approved',
                    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' => $record->status === 'rejected',
                ])>
                    @if($record->status === 'approved')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Disetujui
                    @else
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Ditolak
                    @endif
                </span>
            </p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Mulai</p>
            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                {{ $record->start_date->format('d F Y') }}
            </p>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Selesai</p>
            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                {{ $record->end_date->format('d F Y') }}
            </p>
        </div>
    </div>

    <div>
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Durasi</p>
        <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
            {{ $record->duration }} hari
        </p>
    </div>

    <div>
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Keterangan</p>
        <p class="mt-1 text-base text-gray-900 dark:text-gray-100 whitespace-pre-wrap">
            {{ $record->description }}
        </p>
    </div>

    @if($record->attachment)
    <div>
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Lampiran</p>
        <div class="mt-2">
            <a href="{{ Storage::disk('public')->url($record->attachment) }}" target="_blank" class="block">
                <img 
                    src="{{ Storage::disk('public')->url($record->attachment) }}" 
                    alt="Lampiran" 
                    class="rounded-lg border border-gray-200 dark:border-gray-700 max-w-md hover:opacity-90 transition"
                />
            </a>
            <a href="{{ Storage::disk('public')->url($record->attachment) }}" 
               target="_blank"
               class="mt-2 inline-flex items-center text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                Buka di tab baru
            </a>
        </div>
    </div>
    @endif

    <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500 dark:text-gray-400">Diajukan pada</p>
                <p class="mt-1 text-gray-900 dark:text-gray-100">
                    {{ $record->created_at->format('d F Y, H:i') }}
                </p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-gray-400">Diproses pada</p>
                <p class="mt-1 text-gray-900 dark:text-gray-100">
                    {{ $record->updated_at->format('d F Y, H:i') }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    ({{ $record->created_at->diffForHumans($record->updated_at, true) }})
                </p>
            </div>
        </div>
    </div>
</div>
