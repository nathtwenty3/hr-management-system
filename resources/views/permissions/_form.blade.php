@props (["permission" => null])

<div>
    <label
        for="name"
        class="mb-2 block text-sm font-medium text-text-main"
    >
        Permission Name
    </label>

    <x-text-input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $permission?->name) }}"
        placeholder="Enter permission name"
        class="w-lg"
    />

    @error ("name")
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
