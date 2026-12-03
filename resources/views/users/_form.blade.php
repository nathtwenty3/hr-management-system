@props (["user" => null])

@php
    $defaultSelected = $user ? $user->roles->pluck("name")->all() : [];
    $selectedRoles = old("roles", $defaultSelected);

    $currentRoles = old('roles', $hasRoles->toArray());
    $isSelf       = $user->id === auth()->id();
@endphp

<div class="grid sm:grid-cols-1 lg:grid-cols-2">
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
        <div class="mt-4" x-data="{ showPassword: false }">
            <x-input-label for="password" :value="__('Password')" />

            <div class="relative w-md">
                <x-text-input
                    id="password"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    class="block w-full pr-10"
                    type="password"
                    name="password"
                />
                <button
                    type="button"
                    x-cloak
                    x-on:click="showPassword = !showPassword"
                    class="absolute top-1/2 right-0 flex -translate-y-1/2 cursor-pointer items-center px-3 text-gray-500 focus:outline-none"
                    aria-label="Toggle password visibility"
                >
                    <x-lucide-eye x-show="!showPassword" class="h-4 w-4" />
                    <x-lucide-eye-off x-show="showPassword" class="h-4 w-4" />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <!-- Confirm Password -->
        <div class="mt-4" x-data="{ showConfirmPassword: false }">
            <x-input-label
                for="password_confirmation"
                :value="__('Confirm Password')"
            />

            <div class="relative w-md">
                <x-text-input
                    id="password_confirmation"
                    x-bind:type="showConfirmPassword ? 'text' : 'password'"
                    class="block w-full pr-10"
                    type="password"
                    name="password_confirmation"
                />
                <button
                    type="button"
                    x-cloak
                    x-on:click="showConfirmPassword = !showConfirmPassword"
                    class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3 text-gray-500 hover:text-gray-700 focus:outline-none"
                    aria-label="Toggle confirm password visibility"
                >
                    <x-lucide-eye
                        x-show="!showConfirmPassword"
                        class="h-4 w-4"
                    />
                    <x-lucide-eye-off
                        x-show="showConfirmPassword"
                        class="h-4 w-4"
                    />
                </button>
            </div>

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
                    :disabled="$isSelf"
                >
                </x-toggle>
                {{ $role->name }}
            </label>
        @endforeach
    </div>
</div>