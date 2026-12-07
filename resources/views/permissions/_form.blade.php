@props (["permission" => null])

<div>
    <x-input-label for="name"> Permission Name </x-input-label>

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
