<x-filament-panels::page>
    {{ $this->content }}

    @if ($lastDemoUrl)
        <div class="mb-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-900 ring-1 ring-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-100 dark:ring-emerald-900">
            <div class="font-medium">Провижининг выполнен</div>
            <div class="mt-1"><span class="opacity-70">Демо:</span> <a href="{{ $lastDemoUrl }}" class="underline" target="_blank" rel="noopener">{{ $lastDemoUrl }}</a></div>
            <div><span class="opacity-70">Метаданные:</span> {{ $lastMetadataPath }}</div>
            <div><span class="opacity-70">Run ID:</span> {{ $lastProvisioningRunId }}</div>
        </div>
    @endif

    @if ($lastMetadata)
        <details class="mt-6 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <summary class="cursor-pointer font-medium">Предпросмотр метаданных</summary>
            <pre class="mt-3 overflow-auto text-xs">{{ json_encode($lastMetadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </details>
    @endif
</x-filament-panels::page>
