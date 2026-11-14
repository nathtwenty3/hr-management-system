@props ([
    "name" => "delete-confirm",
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
