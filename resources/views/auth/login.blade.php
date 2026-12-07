<x-guest-layout>
    <div class="w-full max-w-md">
        <div
            class="border-border bg-bg/90 flex flex-col justify-center rounded-md border p-8 shadow-lg backdrop-blur-sm"
            x-data="{ loading: false }"
        >
            <div class="mb-6">
                <img
                    src="{{ asset('logo.webp') }}"
                    alt="Logo"
                    class="mb-6 h-6 w-auto"
                />
                <h2 class="text-2xl font-bold text-gray-900">
                    {{
                        __(
                            "Login to your account",
                        )
                    }}
                </h2>
                <p class="mt-2 font-sans text-gray-500">{{
                    __(
                        "Enter your email and password to access your account",
                    )
                }}</p>
            </div>

            {{-- @if ($errors->has("auth_failed"))
                <div
                    class="mb-4 rounded-md border border-red-200 bg-red-50 p-4"
                >
                    <div class="flex">
                        <div class="text-sm font-medium text-red-800">
                            {{
                                $errors->first(
                                    "auth_failed",
                                )
                            }}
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
                {{-- x-on:submit="loading = true" --}}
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
                            value="@gmail.com"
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
                            class="absolute inset-y-0 right-0 flex cursor-pointer items-center px-3 text-gray-500 focus:outline-none"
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

                {{-- <x-primary-button
                    type="submit"
                    x-bind:disabled="loading"
                    class="mt-6 h-9 w-full"
                >
                    <span> Login </span>
                </x-primary-button> --}}
            </form>
            <footer class="mt-6 text-center text-sm text-gray-500">
                <p class="font bottom-3 mt-5 text-center text-xs text-gray-400">© {{ date("Y") }} HR Management System. All rights reserved.</p>
            </footer>
        </div>
        {{-- <p class="font mt-6 text-center text-xs text-gray-400">© {{ date("Y") }} HR Management System</p> --}}
    </div>
</x-guest-layout>
