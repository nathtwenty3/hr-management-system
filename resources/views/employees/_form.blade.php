@php
    $employee = $employee ?? null;
    $currentPicture = isset($employee) ? $employee->profile_picture : null;
@endphp

<div class="grid grid-cols-12">
    <div class="col-span-6 space-y-3">
        <x-input-label for="profile_picture">
            Upload employee profile picture
        </x-input-label>

        <div>
            <img
                id="preview"
                src="{{ $currentPicture ? Storage::url($currentPicture) : '#' }}"
                data-original-src="{{ $currentPicture ? Storage::url($currentPicture) : '' }}"
                alt="Profile Picture"
                class="border-border h-32 w-32 rounded-full border object-cover {{ $currentPicture ? '' : 'hidden' }}"
            />
            @if (!$currentPicture)
                <div
                    id="placeholder"
                    class="bg-bg-alt border-border flex h-32 w-32 items-center justify-center rounded-full border-2 border-dashed"
                >
                    <x-lucide-image
                        name="user"
                        class="text-text-muted h-8 w-8"
                    />
                </div>
            @endif
        </div>

        <div class="mb-2 flex items-center gap-2">
            <label
                for="profile_picture"
                class="border-border hover:bg-bg-alt items-center rounded border px-3 py-1.5 text-sm font-medium text-gray-700"
            >
                Upload Photo
            </label>
            <input
                id="profile_picture"
                name="profile_picture"
                type="file"
                accept=".jpg,.jpeg,.png,.webp"
                onchange="previewImage(event)"
                class="hidden"
            />
            <button
                id="cancel_profile_picture"
                type="button"
                onclick="cancelProfilePicture()"
                class="border-border hidden rounded border px-3 py-1.5 text-sm font-medium text-red-500 hover:bg-red-50"
            >
                Remove
            </button>
        </div>

        <p class="text-text-muted text-xs">JPG, PNG, WEBP. Maximum size: 2MB.</p>

        <x-input-error :messages="$errors->get('profile_picture')" />
    </div>

    {{-- <hr class="my-6 border-slate-200" /> --}}

    <div class="col-span-6 space-y-4">
        <div class="border-b border-gray-200 pb-2">
            <h3 class="font-semibold text-gray-800">Personal Information</h3>
            <p class="text-sm text-gray-500">Basic employee information.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label
                    for="first_name"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    First Name <span class="text-red-500">*</span>
                </label>

                <x-text-input
                    id="first_name"
                    name="first_name"
                    value="{{ old('first_name', $employee?->first_name) }}"
                    placeholder="Enter first name"
                    class="w-full"
                />

                @error ("first_name")
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label
                    for="last_name"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    Last Name <span class="text-red-500">*</span>
                </label>

                <x-text-input
                    id="last_name"
                    name="last_name"
                    value="{{ old('last_name', $employee?->last_name) }}"
                    placeholder="Enter last name"
                    class="w-full"
                />

                @error ("last_name")
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label
                    for="date_of_birth"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    Date of Birth
                </label>

                <x-date-picker
                    id="date_of_birth"
                    name="date_of_birth"
                    format="MM-DD-YYYY"
                    value="{{ old('date_of_birth', $employee?->date_of_birth?->format('Y-m-d')) }}"
                    class="w-full"
                />

                @error ("date_of_birth")
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label
                    for="gender"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    Gender
                </label>

                <x-select id="gender" name="gender" class="w-full">
                    <option value="">Select Gender</option>

                    <option
                        value="male"
                        @selected (old("gender", $employee?->gender) === "male")
                    >
                        Male
                    </option>

                    <option
                        value="female"
                        @selected (old("gender", $employee?->gender) === "female")
                    >
                        Female
                    </option>

                    <option
                        value="other"
                        @selected (old("gender", $employee?->gender) === "other")
                    >
                        Other
                    </option>
                </x-select>

                @error ("gender")
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Contact Information --}}
<div class="mt-8 space-y-4">
    <div class="border-b border-gray-200 pb-2">
        <h3 class="font-semibold text-gray-800">Contact Information</h3>

        <p class="text-sm text-gray-500">Employee contact details.</p>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label
                for="phone_number"
                class="mb-2 block text-sm font-medium text-gray-700"
            >
                Phone Number
            </label>

            <x-text-input
                id="phone_number"
                name="phone_number"
                value="{{ old('phone_number', $employee?->phone_number) }}"
                placeholder="Enter phone number"
                class="w-full"
            />

            @error ("phone_number")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label
                for="email"
                class="mb-2 block text-sm font-medium text-gray-700"
            >
                Email
            </label>

            <x-text-input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $employee?->email) }}"
                placeholder="Enter email address"
                class="w-full"
            />

            @error ("email")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label
                for="address"
                class="mb-2 block text-sm font-medium text-gray-700"
            >
                Address
            </label>

            <x-textarea-input
                id="address"
                name="address"
                rows="3"
                placeholder="Enter employee address"
                class="w-full"
                >{{
                    old(
                        "address",
                        $employee?->address,
                    )
                }}</x-textarea-input
            >

            @error ("address")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-8 space-y-4">
    <div class="border-b border-gray-200 pb-2">
        <h3 class="font-semibold text-gray-800">Employment Information</h3>

        <p class="text-sm text-gray-500">Department, position and employment details.</p>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label
                for="hire_date"
                class="mb-2 block text-sm font-medium text-gray-700"
            >
                Hire Date <span class="text-red-500">*</span>
            </label>

            <x-text-input
                type="date"
                id="hire_date"
                name="hire_date"
                value="{{ old('hire_date', $employee?->hire_date?->format('Y-m-d')) }}"
                class="w-full"
            />

            @error ("hire_date")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label
                for="department_id"
                class="mb-2 block text-sm font-medium text-gray-700"
            >
                Department <span class="text-red-500">*</span>
            </label>

            <x-select id="department_id" name="department_id" class="w-full">
                <option value="">Select Department</option>

                @foreach ($departments as $department)
                    <option
                        value="{{ $department->id }}"
                        @selected ((string) old("department_id", $employee?->department_id) ===
                                (string) $department->id)
                    >
                        {{ $department->department_name }}
                    </option>
                @endforeach
            </x-select>

            @error ("department_id")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label
                for="position_id"
                class="mb-2 block text-sm font-medium text-gray-700"
            >
                Position <span class="text-red-500">*</span>
            </label>

            <x-select id="position_id" name="position_id" class="w-full">
                <option value="">Select Position</option>

                @foreach ($positions as $position)
                    <option
                        value="{{ $position->id }}"
                        @selected ((string) old("position_id", $employee?->position_id) ===
                                (string) $position->id)
                    >
                        {{ $position->position_name }}
                    </option>
                @endforeach
            </x-select>

            @error ("position_id")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <x-toggle
            id="status"
            name="status"
            value="1"
            :checked="old('status', $employee?->status ?? true)"
        >
            Active Employee
        </x-toggle>
    </div>
</div>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById("preview");
        const placeholder = document.getElementById("placeholder");
        const cancelButton = document.getElementById("cancel_profile_picture");

        if (input.files && input.files[0]) {
            preview.src = URL.createObjectURL(input.files[0]);
            preview.classList.remove("hidden");
            cancelButton.classList.remove("hidden");

            if (placeholder) {
                placeholder.classList.add("hidden");
            }

            preview.onload = function () {
                URL.revokeObjectURL(preview.src);
            };
        }
    }

    function cancelProfilePicture() {
        const input = document.getElementById("profile_picture");
        const preview = document.getElementById("preview");
        const placeholder = document.getElementById("placeholder");
        const cancelButton = document.getElementById("cancel_profile_picture");

        input.value = "";
        cancelButton.classList.add("hidden");

        if (preview.dataset.originalSrc) {
            preview.src = preview.dataset.originalSrc;
            preview.classList.remove("hidden");
        } else {
            preview.src = "#";
            preview.classList.add("hidden");
            placeholder?.classList.remove("hidden");
        }
    }
</script>
