@props (["department" => null])

{{-- Department Name --}}
<div>
    <label
        for="department_name"
        class="mb-2 block text-sm font-medium text-text-main"
    >
        Department Name
    </label>

    <x-text-input
        type="text"
        id="department_name"
        name="department_name"
        value="{{ old('department_name', $department?->department_name) }}"
        placeholder="e.g. Human Resources"
        class="w-xl"
    />

    @error ("department_name")
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

{{-- Description --}}
<div>
    <label
        for="description"
        class="mb-2 block text-sm font-medium text-text-main"
    >
        Description
    </label>

    <x-textarea-input
        id="description"
        name="description"
        rows="4"
        placeholder="Department description..."
        class="w-full"
        >{{
            trim(
                old("description", $department?->description),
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
            :checked="old('is_active', $department?->is_active ?? true)"
        >
            Active
        </x-toggle>
    </div>
</div>
