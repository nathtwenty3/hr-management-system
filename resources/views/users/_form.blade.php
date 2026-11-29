@props (["user" => null])

@php
    $defaultSelected = $user ? $user->roles->pluck("name")->all() : [];
    $selectedRoles = old("roles", $defaultSelected);
@endphp

<div class="grid grid-cols-2">
    <div>
        <label for="name" class="text-text-main mb-2 block text-sm font-medium">
            Name
        </label>

        <x-text-input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $user?->name) }}"
            placeholder=""
            class="w-md"
        />

        @error ("name")
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label
            for="email"
            class="text-text-main mb-2 block text-sm font-medium"
        >
            Email
        </label>

        <x-text-input
            type="text"
            id="email"
            name="email"
            value="{{ old('email', $user?->email) }}"
            placeholder=""
            class="w-md"
        />

        @error ("email")
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    @if (!$user?->exists)
        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input
                id="password"
                class="w-md"
                type="password"
                name="password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label
                for="password_confirmation"
                :value="__('Confirm Password')"
            />

            <x-text-input
                id="password_confirmation"
                class="w-md"
                type="password"
                name="password_confirmation"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />
        </div>
    @endif
</div>

<div class="border-border mt-7 rounded border p-4">
    <label for="roles" class="text-text-main font-medium"> Roles </label>
    <div class="mt-4 grid grid-cols-2 gap-4">
        @foreach ($roles as $role)
            <label
                class="hover:bg-bg-alt flex cursor-pointer items-center gap-2 rounded p-2 text-sm text-gray-700"
            >
                {{-- <input
                    type="checkbox"
                    name="roles[]"
                    value="{{ $role->name }}"
                    @checked (in_array(
                            $role->name,
                            old("roles", $user?->roles->pluck("name")->all() ?? [])
                        ))
                    class="border-border accent-primary focus:ring-primary rounded"
                /> --}}

                <x-toggle
                    id="roles-{{ Str::slug($role->name) }}"
                    name="roles[]"
                    value="{{ $role->name }}"
                    :checked="in_array($role->name, $selectedRoles)"
                >
                </x-toggle>
                {{ $role->name }}
            </label>
        @endforeach
    </div>
</div>
