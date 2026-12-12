@php
    $document = $document ?? null;
@endphp

{{-- Document Information --}}
<div class="border-border bg-bg rounded border p-6" x-data="{ fileError: '' }">
    <div class="mb-5">
        <h3 class="text-text font-semibold">Document Information</h3>
        <p class="text-text-muted text-sm">Enter the employee document details.</p>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        {{-- Document Type --}}
        <div>
            <label
                for="document_type"
                class="text-text mb-2 block text-sm font-medium"
            >
                Document Type <span class="text-red-500">*</span>
            </label>

            <x-select
                class="w-full"
                id="document_type"
                name="document_type"
                required
            >
                <option value="">Select document type</option>

                @foreach ([
                        "National ID",
                        "Passport",
                        "Employment Contract",
                        "Education Certificate",
                        "Professional Certificate",
                        "CV / Resume",
                        "Other"
                    ]
                    as $type)
                    <option
                        value="{{ $type }}"
                        @selected (old("document_type", $document?->document_type) === $type)
                    >
                        {{ $type }}
                    </option>
                @endforeach
            </x-select>

            @error ("document_type")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Document Name --}}
        <div>
            <label
                for="document_name"
                class="text-text mb-2 block text-sm font-medium"
            >
                Document Name <span class="text-red-500">*</span>
            </label>

            <x-text-input
                type="text"
                id="document_name"
                name="document_name"
                value="{{ old('document_name', $document?->document_name) }}"
                placeholder="e.g. National_ID.pdf"
                required
                maxlength="255"
                class="w-full"
            />

            @error ("document_name")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- File Upload --}}
        <div class="md:col-span-2">
            <label
                for="document"
                class="text-text mb-2 block text-sm font-medium"
            >
                Upload File
                @if (!$document)
                    <span class="text-red-500">*</span>
                @endif
            </label>

            <input
                type="file"
                id="document"
                name="document"
                accept=".pdf,.jpg,.jpeg,.png,.webp"
                {{
                    !$document
                        ? "required"
                        : ""
                }}
                class="border-border text-text-muted file:bg-bg-alt file:text-text block w-full rounded border bg-white text-sm file:mr-4 file:border-0 file:px-4 file:py-2.5 file:font-medium hover:file:bg-gray-100"
                @@change="
                    const maxBytes = 10 * 1024 * 1024; // Change 10 to your server limit (e.g., 10MB or 50MB)
                    const file = $event.target.files[0];

                    if (file && file.size > maxBytes) {
                        fileError =
                            'File is too large. Maximum allowed size is 10MB.';
                        $event.target.value = '';
                    } else {
                        fileError = '';
                    }
                "
            />

            <p class="text-text-muted mt-1 text-xs">
                Accepted formats: PDF, JPG, JPEG, PNG, WEBP. Maximum size: 10MB.
                @if ($document)
                    Leave empty to keep the current file.
                @endif
            </p>
            <p
                x-show="fileError"
                x-text="fileError"
                x-cloak
                class="mt-1 text-sm text-red-600"
            ></p>
            @error ("document")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @if ($document)
                <div
                    class="bg-bg-alt mt-3 flex items-center gap-2 rounded-lg p-3"
                >
                    <x-lucide-file-text class="text-primary h-5 w-5" />
                    <div>
                        <p class="text-text text-sm font-medium">
                            {{ $document->document_name }}
                        </p>
                        <p class="text-text-muted text-xs">Current file · {{
                            number_format(
                                $document->file_size / 1024,
                                1,
                            )
                        }} KB</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Status --}}
        <div>
            <label class="text-text mb-2 block text-sm font-medium">
                Status
            </label>

            <x-toggle
                id="is_active"
                name="is_active"
                value="1"
                :checked="old('is_active', $document?->is_active ?? true)"
            >
                Active
            </x-toggle>

            @error ("is_active")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div class="md:col-span-2">
            <label
                for="description"
                class="text-text mb-2 block text-sm font-medium"
            >
                Description
            </label>

            <x-textarea-input
                id="description"
                name="description"
                rows="4"
                placeholder="Enter additional information..."
                class="w-full"
                >{{
                    old(
                        "description",
                        $document?->description,
                    )
                }}</x-textarea-input
            >

            @error ("description")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Actions --}}
    <div
        class="border-border flex items-center justify-end gap-3 border-t pt-6"
    >
        <a
            href="{{ route('employees.documents.index', ['employee' => $employee]) }}"
            class="border-border flex h-8 items-center rounded border px-4 text-sm font-medium text-gray-700 hover:bg-gray-50"
        >
            Cancel
        </a>

        <x-primary-button
            type="submit"
            class="border-border inline-flex items-center gap-2"
        >
            <x-spinner size="sm" x-show="loading" />
            {{-- {{
                $document
                    ? "Update Document"
                    : "Upload Document"
            }} --}}
            <span
                x-text="loading ? 'Processing...' : '{{ $document ? 'Update Document' : 'Upload Document' }}'"
            ></span>
        </x-primary-button>
    </div>
</div>

{{-- <div class="border-border flex items-center justify-end gap-3 border-t pt-6">
    <a
        href="{{ route('employees.documents.index', ['employee' => $employee]) }}"
        class="border-border flex h-8 items-center rounded border px-4 text-sm font-medium text-gray-700 hover:bg-gray-50"
    >
        Cancel
    </a>

    <x-primary-button
        type="submit"
        x-bind:disabled="loading"
        class="border-border inline-flex items-center gap-2"
    >
        <x-spinner size="sm" x-show="loading" />
        
        <span x-text="loading ? 'Creating...' : 'Create'"></span>
    </x-primary-button>
</div> --}}
