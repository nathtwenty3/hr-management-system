@props (["tabs" => [], "defaultTab" => ""])

<div
    x-data="{ activeTab: '{{ $defaultTab ?: array_key_first($tabs) }}' }"
    class="w-full"
>
    <!-- Tab Headers -->
    <div class="border-primary">
        <nav class="-mb-px flex space-x-6" aria-label="Tabs">
            @foreach ($tabs as $key => $label)
                <button
                    type="button"
                    @click="activeTab = '{{ $key }}'"
                    :class="activeTab === '{{ $key }}'
                        ? 'border-primary text-primary'
                        : 'border-transparent text-gray-500 hover:border-border hover:text-text-main '"
                    class="border-b-2 px-1 py-3 text-sm font-medium whitespace-nowrap transition-colors"
                >
                    {{ $label }}
                </button>
            @endforeach
        </nav>
    </div>

    <!-- Tab Panels -->
    <div class="mt-4">{{ $slot }}</div>
</div>
