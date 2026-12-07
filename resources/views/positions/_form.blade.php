@props (["position" => null])

<div>
    <x-input-label for="position_name"> Position Name </x-input-label>

    <x-text-input
        type="text"
        id="position_name"
        name="position_name"
        value="{{ old('position_name', $position?->position_name) }}"
        placeholder="e.g. Software Engineer"
        class="w-full"
    />

    @error ("position_name")
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

{{-- Description --}}
<div>
    <x-input-label for="description"> Description </x-input-label>

    <x-textarea-input
        id="description"
        name="description"
        rows="4"
        placeholder="Enter position description..."
        class="w-full"
        >{{
            trim(
                old("description", $position?->description),
            )
        }}</x-textarea-input
    >

    @error ("description")
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

{{-- Status --}}
<div>
    <div class="flex items-center gap-3">
        <x-toggle
            id="is_active"
            name="is_active"
            value="1"
            :checked="old('is_active', $position?->is_active ?? true)"
        >
            Active
        </x-toggle>
    </div>
</div>
