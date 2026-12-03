@props ([
    "role" => null,
])

@php
    $defaultSelected = $role ? $role->permissions->pluck("name")->all() : [];
    $selectedPermissions = old("permissions", $defaultSelected);
@endphp

<div>
    <div>
        <label for="name" class="text-text-main mb-2 block text-sm font-medium">
            Role Name
        </label>

        <x-text-input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $role?->name) }}"
            placeholder="Enter role name"
            class="w-md"
        />

        @error ("name")
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="mt-7">
        <label for="name" class="text-text-main mb-4 block text-sm font-medium">
            Assign Permissions
        </label>
        
        <div class="grid grid-cols-3 gap-3">
            @foreach ($permissionGroups as $group => $permissions)
                <div class="border-border rounded border">
                    <div class="border-border border-b px-4 py-2">
                        <h4 class="text-text-main text-sm font-medium capitalize">
                            {{
                                Str::headline(
                                    $group,
                                )
                            }}
                        </h4>
                    </div>

                    <div class="grid gap-3 p-2 lg:grid-cols-1">
                        @foreach ($permissions as $permission)
                            <label
                                class="hover:bg-bg-alt flex cursor-pointer items-center justify-between gap-2 rounded p-2 text-sm text-gray-700"
                            >
                                {{-- <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->name }}"
                                    @checked (in_array($permission->name, $selectedPermissions))
                                    class="rounded border-border accent-primary focus:ring-primary"
                                /> --}}

                                {{
                                    Str::headline(
                                        Str::before($permission->name, ".") .
                                            " " .
                                            Str::after($permission->name, "."),
                                    )
                                }}

                                <x-toggle
                                    id="permission-{{ Str::slug($permission->name) }}"
                                    name="permissions[]"
                                    value="{{ $permission->name }}"
                                    :checked="in_array($permission->name, $selectedPermissions)"
                                >
                                </x-toggle>

                                {{-- {{
                                    Str::headline(
                                        Str::after($permission->name, "."),
                                    )
                                }} --}}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        @error ("permissions")
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error ("permissions.*")
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
