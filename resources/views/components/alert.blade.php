{{-- @php
    $types = [
        'success' => [
            'icon' => 'check-circle',
            'class' => 'border-green-200 bg-white  text-green-700',
        ],

        'error' => [
            'icon' => 'x-circle',
            'class' => 'border-red-200 bg-red-50 text-red-700',
        ],

        'warning' => [
            'icon' => 'alert-triangle',
            'class' => 'border-yellow-200 bg-yellow-50 text-yellow-700',
        ],

        'info' => [
            'icon' => 'info',
            'class' => 'border-blue-200 bg-blue-50 text-blue-700',
        ],
    ];


    $alertType = collect(array_keys($types))
        ->first(fn ($type) => session()->has($type));

    $message = $alertType
        ? session($alertType)
        : null;

    $alert = $alertType
        ? $types[$alertType]
        : null;
@endphp

@if ($message)
    <div
        x-data="{
            show: true,

            init() {
                setTimeout(() => {
                    this.show = false;
                }, 4000);
            },
        }"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="pointer-events-none fixed inset-x-0 top-4 z-50 flex justify-center px-4"
        style="display: none"
    >
        <div
            class="pointer-events-auto flex w-fit min-w-70 max-w-md items-center gap-3 rounded border px-4 py-3 text-sm shadow-lg {{ $alert['class'] }}"
        >
            <x-dynamic-component
                :component="'lucide-' . $alert['icon']"
                class="h-4 w-4 shrink-0"
            />

            <div class="flex-1 font-medium">{{ $message }}</div>

            <button
                type="button"
                @click="show = false"
                class="opacity-60 transition-opacity hover:opacity-100"
                aria-label="Close"
            >
                <x-lucide-x class="h-4 w-4" />
            </button>
        </div>
    </div>

@endif --}}

@php
    $types = [
        "success" => [
            "icon" => "circle-check",
            "icon-class" => "text-success",
            "class" => "bg-linear-to-r from-green-50 to-white",
        ],
        "warning" => [
            "icon" => "alert-triangle",
            "icon-class" => "text-warning",
            "class" => "bg-linear-to-r from-yellow-50 to-white",
        ],
        "info" => [
            "icon" => "info",
            "icon-class" => "text-info",
            "class" => "bg-linear-to-r from-blue-50 to-white",
        ],
        "error" => [
            "icon" => "x-circle",
            "icon-class" => "text-error",
            "class" => "bg-linear-to-r from-red-50 to-white",
        ],
    ];

    // $testType = "info";

    // $alertType =
    //     $testType ??
    //     collect(array_keys($types))->first(fn($type) => session()->has($type));

    // $message = $testType
    //     ? "This is a test alert message!"
    //     : ($alertType
    //         ? session($alertType)
    //         : null);

    // $alert = $alertType ? $types[$alertType] : null;

    $alertType = collect(array_keys($types))
        ->first(fn ($type) => session()->has($type));

    $message = $alertType
        ? session($alertType)
        : null;

    $alert = $alertType
        ? $types[$alertType]
        : null;
@endphp

@if ($message)
    <div
        x-data="{
            show: true,
            init() {
                setTimeout(() => {
                    this.show = false;
                }, 4000);
            },
        }"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="pointer-events-none fixed inset-x-0 top-4 z-50 flex justify-center px-4"
        style="display: none"
    >
        <!-- Neutral box classes (border, background, and text) -->
        <div
            class="pointer-events-auto flex w-fit max-w-md min-w-70 items-center gap-3 rounded {{ $alert['class'] }} border border-border px-4 py-4 text-sm font-medium text-text-main shadow-lg"
        >
            {{-- Icon (Only this gets the color now) --}}
            <x-dynamic-component
                :component="'lucide-' . $alert['icon']"
                class="h-4.5 w-4.5 shrink-0 {{ $alert['icon-class'] }}"
            />

            {{-- Message --}}
            <div class="flex-1 font-medium">{{ $message }}</div>

            {{-- Close --}}
            <button
                type="button"
                @click="show = false"
                class="text-text-muted opacity-60 transition-opacity hover:opacity-100"
                aria-label="Close"
            >
                <x-lucide-x class="h-4 w-4" />
            </button>
        </div>
    </div>
@endif
