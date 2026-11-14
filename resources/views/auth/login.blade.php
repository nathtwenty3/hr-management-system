<x-guest-layout>
    {{-- <div class="w-full max-w-md">
        <div
            class="border-border bg-bg rounded-md border p-8 shadow-xl"
            x-data="{ loading: false }"
        >
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
                <p class="mt-2 text-gray-500">Sign in to your account</p>
            </div>

            <form
                method="POST"
                action="{{ route('login') }}"
                @submit="loading = true"
                :disabled="loading"
            >
                @csrf
                <!-- Email -->
                <div>
                    <label
                        for="email"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Email
                    </label>
                    <div class="relative flex items-center">
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"
                        >
                            <x-lucide-mail class="text-text-muted h-4 w-4" />
                        </div>
                        <x-text-input
                            id="email"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Enter your email"
                            class="block w-full pl-10 pr-10
                            {{ $errors->has('email')
                                ? 'ring-1 ring-red-500 focus:ring-red-500'
                                : 'ring-1 ring-gray-400 focus:ring-primary'
                            }}"
                        />
                    </div>
                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"
                    />
                </div>

                <div class="mt-5" x-data="{ showPassword: false }">
                    <div class="mb-2 flex items-center justify-between">
                        <label
                            for="password"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Password
                        </label>
                    </div>

                    <div class="relative flex items-center">
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"
                        >
                            <x-lucide-lock class="text-text-muted h-4 w-4" />
                        </div>

                        <x-text-input
                            id="password"
                            x-bind:type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="block w-full pr-10 pl-10"
                        />

                        <button
                            type="button"
                            x-on:click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 focus:outline-none"
                            aria-label="Toggle password visibility"
                        >
                            <x-lucide-eye
                                x-show="!showPassword"
                                class="h-5 w-5"
                            />
                            <x-lucide-eye-off
                                x-show="showPassword"
                                class="h-5 w-5"
                            />
                        </button>
                    </div>
                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2"
                    />
                </div>

                <!-- Login Button -->
                <x-primary-button
                    x-bind:disabled="loading"
                    class="mt-6 w-full font-semibold"
                    x-bind:class="
                        loading
                            ? 'bg-gray-400 cursor-not-allowed'
                            : 'bg-primary hover:bg-primary-hover'
                    "
                >
                    <span x-show="!loading"> Login </span>
                    <span
                        x-show="loading"
                        class="flex items-center justify-center gap-2"
                    >
                        <x-lucide-loader class="h-4 animate-spin" />
                    </span>
                </x-primary-button>
            </form>
            <p class="mt-6 text-center text-xs text-gray-400">© {{ date('Y') }} HR Management System</p>
        </div>
    </div> --}}

    <div class="w-full max-w-md">
        <div
            class="border-border bg-bg flex flex-col justify-center rounded-md border p-8"
            x-data="{ loading: false }"
        >
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
                <p class="mt-2 font-sans text-gray-500">Sign in to your account</p>
            </div>

            {{-- @if ($errors->has('auth_failed'))
                <div class="mb-4 rounded-md bg-red-50 p-4 border border-red-200">
                    <div class="flex">
                        <div class="text-sm font-medium text-red-800">
                            {{ $errors->first('auth_failed') }}
                        </div>
                    </div>
                </div>
            @endif --}}

            <form
                method="POST"
                action="{{ route('login') }}"
                x-data="{ loading: false }"
                {{-- x-on:submit.prevent="
                    loading = true;
                    setTimeout(() => {
                        loading = false;
                    }, 5000);
                " --}}
                @@submit="loading = true"
            >
                @csrf
                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <div class="relative flex items-center">
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"
                        >
                            <x-lucide-mail class="text-text-muted h-4 w-4" />
                        </div>
                        <x-text-input
                            id="email"
                            type="email"
                            name="email"
                            :value="old('email')"
                            placeholder="name@example.com"
                            class="block w-full pr-10 pl-10"
                        />
                    </div>
                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"
                    />
                    <x-input-error
                        :messages="$errors->get('auth_failed')"
                        class="mt-2"
                    />
                </div>
                <!-- End Email -->

                <!-- Password -->
                <div class="mt-5" x-data="{ showPassword: false }">
                    <x-input-label for="password" :value="__('Password')" />

                    <div class="relative flex items-center">
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"
                        >
                            <x-lucide-lock class="text-text-muted h-4 w-4" />
                        </div>

                        <x-text-input
                            id="password"
                            x-bind:type="showPassword ? 'text' : 'password'"
                            name="password"
                            :value="old('password')"
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="block w-full pr-10 pl-10"
                        />

                        <button
                            type="button"
                            x-cloak
                            x-on:click="showPassword = !showPassword"
                            class="absolute inset-y-0 cursor-pointer right-0 flex items-center px-3 text-gray-500 focus:outline-none"
                            aria-label="Toggle password visibility"
                        >
                            <x-lucide-eye
                                x-show="!showPassword"
                                class="h-4 w-4"
                            />
                            <x-lucide-eye-off
                                x-show="showPassword"
                                class="h-4 w-4"
                            />
                        </button>
                    </div>
                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2"
                    />
                </div>
                <!-- End Password -->

                <!-- Login Button -->
                <x-primary-button
                    type="submit"
                    x-bind:disabled="loading"
                    class="mt-6 w-full font-semibold disabled:pointer-events-none disabled:cursor-not-allowed"
                >
                    <span
                        x-show="loading"
                        class="mr-3 -ml-1 flex items-center justify-center gap-2"
                    >
                        <x-lucide-loader class="h-4 animate-spin" />
                    </span>

                    <span x-text="loading ? 'Logging in...' : 'Log in'"
                        >Log in</span
                    >
                </x-primary-button>

                {{-- <div class="mt-4 flex items-center justify-end">
                    <button
                        type="submit"
                        :disabled="loading"
                        class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out hover:bg-gray-700 focus:bg-gray-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none active:bg-gray-900 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <!-- Tailwind Loading Spinner (Hidden by default, shows when loading is true) -->
                        <svg x-show="
                                loading
                            " class="mr-3 -ml-1 h-4 w-4 animate-spin text-white" xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" x-cloak>
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>

                        <!-- Button Text changes dynamically -->
                        <span x-text="loading ? 'Logging in...' : 'Log in'"
                            >Log in</span
                        >
                    </button>
                </div> --}}

                {{-- <x-primary-button
                    type="submit"
                    x-bind:disabled="loading"
                    class="mt-6 h-9 w-full"
                >
                    <span> Login </span>
                </x-primary-button> --}}
            </form>
        </div>
        {{-- <p class="font mt-6 text-center text-xs text-gray-400">© {{ date("Y") }} HR Management System</p> --}}
    </div>
</x-guest-layout>
