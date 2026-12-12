<div class="border-border m-2 overflow-x-auto rounded border">
    <table class="w-full text-left text-sm text-nowrap">
        <thead class="border-border bg-bg-alt text-text-muted border-b">
            <tr>
                <th class="px-6 py-2">#</th>
                <th class="px-6 py-2">Permission Name</th>
                <th class="px-6 py-2">Guard</th>
                <th class="px-6 py-2">Created</th>
                <th class="px-6 py-2">Updated</th>
                <th class="px-6 py-2 text-right">Action</th>
            </tr>
        </thead>

        <tbody class="divide-border relative divide-y">
            <tr x-show="loading">
                <td colspan="6" class="text-center">
                    <div
                        class="flex flex-col items-center justify-center gap-2"
                    >
                        <x-spinner size="md" color="text-primary" />
                    </div>
                </td>
            </tr>

            @forelse ($permissions as $permission)
                <tr x-show="!loading">
                    <td class="px-6 odd:bg-white even:bg-gray-50">
                        {{
                            $permissions->firstItem() +
                                $loop->index
                        }}
                    </td>
                    <td class="px-6 font-medium text-gray-900">
                        {{ $permission->name }}
                    </td>
                    <td class="text-text-muted px-6">
                        {{ $permission->guard_name }}
                    </td>
                    <td class="text-text-muted px-6">
                        {{
                            $permission->created_at->format(
                                "d M, Y",
                            )
                        }}
                    </td>
                    <td class="text-text-muted px-6">
                        {{
                            $permission->updated_at->format(
                                "d M, Y",
                            )
                        }}
                    </td>
                    <td class="px-4 text-right">
                        <div class="flex justify-end gap-2">
                            @can ("edit.permissions")
                                <button
                                    class="hover:bg-bg-alt rounded p-2 text-gray-500"
                                    onclick="window.location.href='{{ route('permissions.edit', $permission) }}'"
                                >
                                    <x-lucide-edit-2 class="h-4 w-4" />
                                </button>
                            @endcan
                            @can ("delete.permissions")
                                <button
                                    x-data
                                    class="hover:bg-bg-alt gap-2 rounded p-2 text-red-500"
                                    x-on:click="
                                                    $dispatch('confirm-modal', {                                                    
                                                        name: 'delete-permission',
                                                        action: '{{ route('permissions.destroy', $permission) }}',
                                                        itemName: '{{ $permission->name }}'
                                                    });
                                                "
                                >
                                    <x-lucide-trash class="h-4 w-4" />
                                </button>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr x-show="!loading">
                    <td colspan="6" class="py-4! text-center text-gray-500">
                        <span>No permissions found.</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
