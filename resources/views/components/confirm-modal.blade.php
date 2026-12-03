{{-- @props ([
    "name" => "confirm-modal",
    "title" => null,
    "description" => null,
    "maxWidth" => "md",
])

<x-modal :name="$name" :maxWidth="$maxWidth" focusable>
    <div
        x-data="{
            action: '',
            itemName: '',
            open(event) {
                if (event.detail.name !== '{{ $name }}') return;
                this.action = event.detail.action;
                this.itemName = event.detail.itemName ?? '';
                $dispatch('open-modal', '{{ $name }}');
            }
        }"
        x-on:delete-confirm.window="open($event)"
    >
        <div class="flex items-start gap-4">
            <div class="flex-1">
                <h3 class="text-text-main text-lg font-semibold">
                    {{ $title }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">{{ $description }}<span class="text-text-main" x-text="itemName"></span></p>
            </div>
        </div>

        <form
            :action="action"
            method="POST"
            class="mt-6 flex justify-end gap-3"
            x-data="{ loading: false }"
            x-on:submit="loading = true"
        >
            @csrf
            @method ("DELETE")

            <button
                type="button"
                x-on:click="$dispatch('close-modal', '{{ $name }}')"
                class="border-border bg-bg-alt text-text-main rounded border px-4 py-1 hover:bg-gray-200"
            >
                Cancel
            </button>

            <button
                type="submit"
                x-bind:disabled="loading"
                class="border-border inline-flex items-center gap-2 rounded border bg-red-600 px-4 py-1 text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-70"
            >
                <x-spinner size="sm" x-show="loading" />
                Delete
            </button>
        </form>
    </div>
</x-modal> --}}

@props ([
    "name" => "confirm-modal",
    "title" => "Are you sure?",
    "description" => "This action cannot be undone.",
    "maxWidth" => "md",
    "method" => "POST", // POST, PUT, PATCH, DELETE
    "confirmText" => "Confirm",
    "cancelText" => "Cancel",
    "confirmColor" => "red", // red, blue, green, amber
    "icon" => null,
])

@php
    $colors = [
        "red" => "bg-red-600 hover:bg-red-700",
        "blue" => "bg-blue-600 hover:bg-blue-700",
        "green" => "bg-green-600 hover:bg-green-700",
        "amber" => "bg-amber-600 hover:bg-amber-700",
        "primary" => "bg-primary hover:bg-primary-hover",
    ];
    $confirmBtnClass = $colors[$confirmColor] ?? $colors["red"];

    $iconColors = [
        "red" => "text-red-500",
        "blue" => "text-blue-500",
        "green" => "text-green-500",
        "amber" => "text-amber-500",
        "primary" => "text-primary",
    ];
    $iconClass = $iconColors[$confirmColor] ?? $iconColors["red"];
@endphp

<x-modal :name="$name" :maxWidth="$maxWidth" focusable>
    <div
        x-data="{
            action: '',
            itemName: '',
            open(event) {
                if (event.detail.name !== '{{ $name }}') return;
                this.action = event.detail.action;
                this.itemName = event.detail.itemName ?? '';
                $dispatch('open-modal', '{{ $name }}');
            }
        }"
        x-on:confirm-modal.window="open($event)"
    >
        <div class="flex items-start gap-4">
            @if ($icon)
                {{-- Icon --}}
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-{{ $confirmColor }}-100"
                >
                    <x-dynamic-component
                        :component="'lucide-' . $icon"
                        class="h-5 w-5 {{ $iconClass }}"
                    />
                </div>
            @endif

            {{-- Content --}}
            <div class="flex-1">
                <h3 class="text-text-main text-lg font-semibold">
                    {{ $title }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $description }}
                    <span
                        class="text-text-main font-medium"
                        x-text="itemName"
                    ></span>
                </p>
            </div>
        </div>

        {{-- Form --}}
        <form
            :action="action"
            method="POST"
            class="mt-6 flex justify-end gap-3"
            x-data="{ loading: false }"
            x-on:submit="loading = true"
        >
            @csrf
            @if (strtoupper($method) !== "POST")
                @method ($method)
            @endif

            <button
                type="button"
                x-on:click="$dispatch('close-modal', '{{ $name }}')"
                class="border-border bg-bg-alt text-text-main rounded border px-4 py-1 hover:bg-gray-200"
            >
                {{ $cancelText }}
            </button>

            <button
                type="submit"
                x-bind:disabled="loading"
                class="inline-flex items-center gap-2 rounded border border-transparent px-4 py-1 text-white disabled:cursor-not-allowed disabled:opacity-70 {{ $confirmBtnClass }}"
            >
                <x-spinner size="sm" x-show="loading" />
                {{ $confirmText }}
            </button>
        </form>
    </div>
</x-modal>


{{-- <x-modal :name="$name" :maxWidth="$maxWidth" focusable>
    <div
        class="px-2 py-0"
        x-data="{
            action: '',
            itemName: '',
            open(event) {
                if (event.detail.name !== '{{ $name }}') return;
                this.action = event.detail.action;
                this.itemName = event.detail.itemName ?? '';
                $dispatch('open-modal', '{{ $name }}');
            }
        }"
        x-on:delete-confirm.window="open($event)"
    >
        <h1 class="flex">
            <span class="text-text-main text-lg font-semibold">
                {{ $title }}
            </span>
        </h1>
        <h2 class="text-text-main mt-3 text-lg font-medium">
            Are you sure you want to delete this department?
        </h2>
        <p class="text-text-muted mt-1 text-sm">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
        
    </div>
</x-modal> --}}
