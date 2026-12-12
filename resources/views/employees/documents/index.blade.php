<x-app-layout>
    <a
        href="{{ route('employees.index', ['employee' => $employee]) }}"
        class="text-text-muted hover:text-text-main mb-3 flex h-8 max-w-fit items-center pr-3 text-sm font-medium"
    >
        <x-lucide-arrow-left class="mr-2 h-4 w-4" />
        Back
    </a>

    <div>
        <div class="max-w-8xl mx-auto space-y-5">
            {{-- Documents Table --}}
            <div class="border-border bg-bg overflow-hidden rounded border">
                {{-- Employee Information --}}
                <div class="flex items-center justify-between p-5">
                    <div class="flex items-center gap-4">
                        @if ($employee->profile_picture)
                            <img
                                src="{{ asset('storage/' . $employee->profile_picture) }}"
                                alt="{{ $employee->full_name }}"
                                class="h-14 w-14 rounded-full object-cover"
                            />
                        @else
                            <div
                                class="bg-bg-alt flex h-14 w-14 items-center justify-center rounded-full"
                            >
                                <i
                                    data-lucide="user"
                                    class="text-text-muted h-7 w-7"
                                ></i>
                            </div>
                        @endif

                        <div>
                            <h3 class="text-text font-semibold">
                                {{ $employee->full_name }}
                            </h3>
                            <p class="text-text-muted text-sm">
                                {{ $employee->employee_code }}
                            </p>
                        </div>
                    </div>
                    <a
                        href="{{ route('employees.documents.create', $employee) }}"
                        class="bg-primary hover:bg-primary-hover flex h-8 items-center gap-2 rounded px-4 text-sm text-nowrap text-white focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <x-lucide-upload class="h-4 w-4" />
                        Upload Document
                    </a>
                </div>

                {{-- <div class="px-5 py-2">
                    <h3 class="text-text font-semibold">Document List</h3>
                    <p class="text-text-muted text-sm">
                        {{ $documents->total() }} document(s)
                    </p>
                </div> --}}

                <div class="px-4 py-2">
                    <h3 class="text-text-main font-semibold">All File</h3>
                </div>

                <div class="m-2 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead
                            class="border-border bg-bg-alt text-text-muted border"
                        >
                            <tr>
                                <th class="px-5 py-3 font-medium">Document</th>
                                <th class="px-5 py-3 font-medium">Type</th>
                                <th class="px-5 py-3 font-medium">Size</th>
                                <th class="px-5 py-3 font-medium">File type</th>
                                <th class="px-5 py-3 font-medium">Upload By</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 text-right font-medium">
                                    Action
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-border divide-y">
                            @forelse ($documents as $document)
                                <tr class="hover:bg-bg-alt/50">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <x-lucide-file-text
                                                class="text-primary h-5 w-5 shrink-0"
                                            />
                                            <div class="text-sm">
                                                {{ $document->original_file_name }}
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-text-muted px-5 py-4">
                                        {{ $document->document_type }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @php
                                            $fileSize = $document->file_size / 1024;
                                        @endphp
                                        @if ($fileSize >= 1024)
                                            {{
                                                number_format(
                                                    $fileSize / 1024,
                                                    1,
                                                )
                                            }} MB
                                        @else
                                            {{
                                                number_format(
                                                    $fileSize,
                                                    1,
                                                )
                                            }} KB
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        @php
                                            $fileType = match ($document->mime_type) {
                                                "application/pdf" => "PDF",
                                                "image/jpeg" => "JPG",
                                                "image/png" => "PNG",
                                                "image/webp" => "WEBP",
                                                default => strtoupper(pathinfo($document->file_path, PATHINFO_EXTENSION)),
                                            };
                                        @endphp

                                        <span
                                            class="bg-bg-alt text-text-muted rounded-md px-2.5 py-1 text-xs font-semibold"
                                        >
                                            {{ $fileType }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            @if ($document->uploadedBy)
                                                <span class="text-text text-sm">
                                                    {{
                                                        $document->uploadedBy
                                                            ->name
                                                    }}
                                                </span>
                                            @else
                                                <span
                                                    class="text-text-muted text-sm"
                                                >
                                                    Unknown
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($document->is_active)
                                            <span
                                                class="rounded bg-green-100 px-3 py-1 text-xs font-medium text-green-500"
                                            >
                                                Active
                                            </span>
                                        @else
                                            <span
                                                class="rounded bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600"
                                            >
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5">
                                        <div
                                            class="flex items-center justify-end gap-2"
                                        >
                                            <a
                                                href="{{ route('employees.documents.download', [
                                                    'employee' => $employee->id,
                                                    'document' => $document->id,
                                                ]) }}"
                                                class="text-text-muted hover:bg-bg-alt hover:text-primary rounded-lg p-2"
                                                title="Download"
                                            >
                                                <x-lucide-download
                                                    class="h-4 w-4"
                                                />
                                            </a>

                                            <a
                                                href="{{ route('employees.documents.edit', [$employee, $document]) }}"
                                                class="text-text-muted hover:bg-bg-alt hover:text-primary rounded-lg p-2"
                                                title="Edit"
                                            >
                                                <x-lucide-pencil
                                                    class="h-4 w-4"
                                                />
                                            </a>

                                            <button
                                                type="button"
                                                class="text-text-muted rounded-lg p-2 hover:bg-red-50 hover:text-red-600"
                                                title="Delete"
                                                x-on:click="$dispatch('confirm-modal', {
                                                    name: 'delete-employee-document',
                                                    action: '{{ route('employees.documents.destroy', [$employee, $document]) }}',
                                                    itemName: @js($document->document_name)
                                                })"
                                            >
                                                <x-lucide-trash
                                                    class="h-4 w-4"
                                                />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="7"
                                        class="px-5 py-12 text-center"
                                    >
                                        <x-lucide-folder-open
                                            class="text-text-muted mx-auto mb-3 h-10 w-10"
                                        />
                                        <p class="text-text font-medium">No documents found</p>
                                        <p class="text-text-muted mt-1 text-sm">Upload the first document for this employee.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-pagination :paginator="$documents" />
            </div>
        </div>

        <x-confirm-modal
            name="delete-employee-document"
            title="Delete Document"
            description="Are you sure you want to delete this document?"
            maxWidth="md"
            method="DELETE"
            confirmText="Delete"
            confirmColor="red"
        />
</x-app-layout>
