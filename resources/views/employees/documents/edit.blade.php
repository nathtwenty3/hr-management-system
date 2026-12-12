<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Edit Employee Document
            </h2>
            <p class="text-sm text-gray-500">
                Update document information for {{ $employee->full_name }}
            </p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-5 sm:px-6 lg:px-8">
            <form
                method="POST"
                action="{{ route('employees.documents.update', ['employee' => $employee, 'document' => $document]) }}"
                enctype="multipart/form-data"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @method ("PUT")

                @include ("employees.documents._form",
                    [
                        "employee" => $employee,
                        "document" => $document
                    ])
            </form>
        </div>
    </div>
</x-app-layout>
