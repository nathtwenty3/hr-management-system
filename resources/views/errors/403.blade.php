<x-app-layout>
    {{-- <div
        class="flex min-h-[60vh] flex-col items-center justify-center p-6 text-center"
    >
        <x-lucide-shield-x class="h-16 w-16 text-red-400" />
        <h1 class="mt-4 text-2xl font-bold">គ្មានសិទ្ធិចូល</h1>
        <p class="mt-2 text-gray-600">អ្នកមិនមានសិទ្ធិចូលទំព័រនេះទេ។ សូមទាក់ទង admin ប្រសិនបើអ្នកត្រូវការសិទ្ធិបន្ថែម។</p>

        <div class="mt-6 flex flex-wrap justify-center gap-2">
            <a
                href="{{ \App\Support\HomeRedirector::for(auth()->user()) }}"
                class="bg-primary hover:bg-primary-hover rounded px-4 py-2 text-sm text-white"
            >
                ត្រឡប់ទៅទំព័រដំបូង
            </a>
            <a
                href="{{ route('profile.edit') }}"
                class="rounded border px-4 py-2 text-sm"
            >
                កែប្រវត្តិរូប
            </a>
        </div>
    </div> --}}

    <div
        class="flex min-h-[90vh] flex-col items-center justify-center px-4 text-center"
    >
        <!-- Error Heading -->
        {{-- <h1
            class="text-primary text-7xl font-semibold tracking-tight"
        >
            403
        </h1> --}}

        <x-lucide-shield-x class="h-16 w-16 text-red-400" />
        <p class="text-text-main mt-2 text-2xl font-semibold">Access Denied</p>

        <!-- Description -->
        <p class="text-text-muted mt-4 max-w-md text-sm">You do not have permission to access this resource. contact your administrator for assistance.</p>
        <div class="mt-6 flex flex-wrap justify-center gap-2">
            <a
                href="{{ \App\Support\HomeRedirector::for(auth()->user()) }}"
                class="rounded border px-4 py-2 text-sm"
            >
                Go Back to Home
            </a>
            <button
                onclick="window.location.reload()"
                class="bg-primary hover:bg-primary-hover rounded px-4 py-2 text-sm text-white"
            >
                <x-lucide-refresh-cw class="mr-2 inline h-4 w-4" />
                Refresh
            </button>
        </div>
    </div>
</x-app-layout>
