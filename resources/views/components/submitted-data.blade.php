@props([
    'data' => null,
])

@if ($data !== null)
    <div class="mt-6">
        <x-filament::section
            heading="Submitted Data"
            icon="heroicon-o-code-bracket"
        >
            <pre class="overflow-x-auto rounded-lg bg-gray-950 p-4 text-sm text-gray-100 dark:bg-gray-900"><code>{{ json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</code></pre>
        </x-filament::section>
    </div>
@endif
