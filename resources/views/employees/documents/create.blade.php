<x-app-layout>
    <div class="mx-auto max-w-5xl">
        <a
            href="{{ route('employees.documents.index', ['employee' => $employee]) }}"
            class="text-text-muted hover:text-text-main mb-3 flex h-8 max-w-fit items-center pr-3 text-sm font-medium"
        >
            <x-lucide-arrow-left class="mr-2 h-4 w-4" />
            Back
        </a>

        <form
            method="POST"
            action="{{ route('employees.documents.store', ['employee' => $employee]) }}"
            enctype="multipart/form-data"
            class="space-y-6"
            x-data="{ loading: false }"
            x-on:submit="loading = true"
        >
            @csrf

            @include ("employees.documents._form",
                [
                    "employee" => $employee,
                    "document" => null
                ])
        </form>
    </div>
</x-app-layout>
