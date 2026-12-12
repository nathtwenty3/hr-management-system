{{-- @php
    $types = [
        "success" => [
            "icon" => "circle-check",
            "icon-class" => "text-success",
            "class" => "bg-linear-to-r from-green-50 to-white",
        ],
        "warning" => [
            "icon" => "alert-triangle",
            "icon-class" => "text-warning",
            "class" => "bg-linear-to-r from-yellow-50 to-white",
        ],
        "info" => [
            "icon" => "info",
            "icon-class" => "text-info",
            "class" => "bg-linear-to-r from-blue-50 to-white",
        ],
        "error" => [
            "icon" => "x-circle",
            "icon-class" => "text-error",
            "class" => "bg-linear-to-r from-red-50 to-white",
        ],
    ];

    $alertType = collect(array_keys($types))->first(
        fn($type) => session()->has($type),
    );

    $message = $alertType ? session($alertType) : null;

    $alert = $alertType ? $types[$alertType] : null;
@endphp

@if ($message)
    <div
        x-data="{
            show: true,
            init() {
                setTimeout(() => {
                    this.show = false;
                }, 4000);
            },
        }"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="pointer-events-none fixed inset-x-0 top-4 z-50 flex justify-center px-4"
        style="display: none"
    >
        <div
            class="pointer-events-auto flex w-fit max-w-md min-w-70 items-center gap-3 rounded {{ $alert['class'] }} border border-border px-4 py-4 text-sm font-medium text-text-main shadow-lg"
        >
            <x-dynamic-component
                :component="'lucide-' . $alert['icon']"
                class="h-4.5 w-4.5 shrink-0 {{ $alert['icon-class'] }}"
            />

            <div class="flex-1 font-medium">{{ $message }}</div>

            <button
                type="button"
                @click="show = false"
                class="text-text-muted opacity-60 transition-opacity hover:opacity-100"
                aria-label="Close"
            >
                <x-lucide-x class="h-4 w-4" />
            </button>
        </div>
    </div>
@endif --}}

{{-- New --}}
@props ([
    "position" => "top-center",
    "max" => 4,
    "duration" => 4000,
    "layout" => "default",
])

@php
    $types = [
        "success" => ["class" => "bg-linear-to-r from-green-50 to-white"],
        "warning" => ["class" => "bg-linear-to-r from-yellow-50 to-white"],
        "info" => ["class" => "bg-linear-to-r from-blue-50 to-white"],
        "error" => ["class" => "bg-linear-to-r from-red-50 to-white"],
    ];

    $initialToasts = collect(array_keys($types))
        ->filter(fn($t) => session()->has($t))
        ->flatMap(
            fn($t) => collect((array) session($t))
                ->filter(fn($m) => filled($m))
                ->map(fn($m) => ["type" => $t, "message" => $m]),
        )
        ->values()
        ->all();
@endphp

@once
    <script>
        document.addEventListener("alpine:init", () => {
            Alpine.data("toastContainer", (config = {}) => ({
                toasts: [],
                toastsHovered: false,
                expanded: config.layout === "expanded",
                layout: config.layout || "default",
                position: config.position || "top-center",
                paddingBetweenToasts: 15,
                maxToasts: config.max || 4,
                duration: config.duration || 4000,
                timers: {},

                init() {
                    (config.initial || []).forEach((t) => {
                        this.toasts.push({
                            id: "toast-" + Math.random().toString(16).slice(2),
                            ...t,
                        });
                    });
                    this.$nextTick(() => this.stackToasts());

                    this.$watch("toastsHovered", (value) => {
                        if (this.layout === "expanded") return;
                        this.expanded = value;
                        this.stackToasts();
                    });
                },

                // ─── Timer logic (works for ALL toasts) ───
                startTimer(id) {
                    const remaining =
                        this.timers[id]?.remaining ?? this.duration;
                    this.timers[id] = {
                        remaining,
                        startedAt: Date.now(),
                        timeout: setTimeout(
                            () => this.burnToast(id),
                            remaining,
                        ),
                    };
                },

                pauseTimer(id) {
                    const t = this.timers[id];
                    if (!t || !t.timeout) return;
                    clearTimeout(t.timeout);
                    t.remaining -= Date.now() - t.startedAt;
                    t.timeout = null;
                },

                resumeTimer(id) {
                    const t = this.timers[id];
                    if (!t || t.timeout) return;
                    t.startedAt = Date.now();
                    t.timeout = setTimeout(
                        () => this.burnToast(id),
                        t.remaining,
                    );
                },

                addToast(data) {
                    while (this.toasts.length >= this.maxToasts) {
                        const evicted = this.toasts.pop();
                        if (evicted && this.timers[evicted.id]?.timeout) {
                            clearTimeout(this.timers[evicted.id].timeout);
                        }
                        if (evicted) delete this.timers[evicted.id];
                    }
                    const toast = {
                        id: "toast-" + Math.random().toString(16).slice(2),
                        ...data,
                    };
                    this.toasts.unshift(toast);
                    this.$nextTick(() => this.stackToasts());
                },

                deleteToastWithId(id) {
                    if (this.timers[id]?.timeout)
                        clearTimeout(this.timers[id].timeout);
                    delete this.timers[id];
                    this.toasts = this.toasts.filter((t) => t.id !== id);
                    this.$nextTick(() => this.stackToasts());
                },

                burnToast(id) {
                    if (this.timers[id]?.timeout)
                        clearTimeout(this.timers[id].timeout);
                    delete this.timers[id];
                    const el = document.getElementById(id);
                    if (!el) return this.deleteToastWithId(id);
                    el.classList.remove("translate-y-0", "opacity-100");
                    el.classList.add(
                        this.position.includes("bottom")
                            ? "translate-y-full"
                            : "-translate-y-full",
                        "opacity-0",
                    );
                    setTimeout(() => this.deleteToastWithId(id), 300);
                },

                get positionClasses() {
                    return (
                        {
                            "top-right": "right-0 top-0 sm:mt-6 sm:mr-6",
                            "top-left": "left-0 top-0 sm:mt-6 sm:ml-6",
                            "top-center":
                                "left-1/2 -translate-x-1/2 top-0 sm:mt-6",
                            "bottom-right": "right-0 bottom-0 sm:mr-6 sm:mb-6",
                            "bottom-left": "left-0 bottom-0 sm:ml-6 sm:mb-6",
                            "bottom-center":
                                "left-1/2 -translate-x-1/2 bottom-0 sm:mb-6",
                        }[this.position] || ""
                    );
                },
            }));
        });
    </script>
@endonce

<div
    class="relative h-auto w-auto"
    x-data
    x-init="
        window.toast = function (message, options = {}) {
            window.dispatchEvent(
                new CustomEvent('toast-show', {
                    detail: {
                        type: options.type || 'info',
                        message: message,
                        description: options.description || '',
                        position: options.position || null,
                        html: options.html || '',
                    },
                }),
            );
        }
    "
>
    <template x-teleport="body">
        <ul
            x-data="toastContainer({
                initial: @js($initialToasts),
                position: '{{ $position }}',
                layout: '{{ $layout }}',
                max: {{ $max }},
                duration: {{ $duration }},
            })"
            @toast-show.window="
                if ($event.detail.position) position = $event.detail.position;
                addToast($event.detail);
            "
            @mouseenter="toastsHovered = true"
            @mouseleave="toastsHovered = false"
            class="group fixed z-99 block w-full sm:max-w-md"
            :class="positionClasses"
            x-cloak
        >
            <template x-for="(toast, index) in toasts" :key="toast.id">
                <li
                    :id="toast.id"
                    x-data="{ toastHovered: false }"
                    x-init="
                        $el.firstElementChild.classList.add(
                            'opacity-0',
                            position.includes('bottom')
                                ? 'translate-y-full'
                                : '-translate-y-full',
                        );
                        setTimeout(() => {
                            $el.firstElementChild.classList.remove(
                                'opacity-0',
                                'translate-y-full',
                                '-translate-y-full',
                            );
                            $el.firstElementChild.classList.add(
                                'opacity-100',
                                'translate-y-0',
                            );
                            setTimeout(() => stackToasts(), 10);
                        }, 50);
                        startTimer(toast.id);
                    "
                    @mouseenter="pauseTimer(toast.id)"
                    @mouseleave="resumeTimer(toast.id)"
                    @mouseover="toastHovered = true"
                    @mouseout="toastHovered = false"
                    class="absolute w-full duration-300 ease-out select-none"
                >
                    <span
                        class="border-border group relative flex w-full flex-col items-start rounded border shadow-lg transition-all duration-300 ease-out sm:rounded-md"
                        :class="{
                            'p-4': !toast.html,
                            'p-0': toast.html,
                            'bg-linear-to-r from-green-50 to-white':
                                toast.type === 'success',
                            'bg-linear-to-r from-yellow-50 to-white':
                                toast.type === 'warning',
                            'bg-linear-to-r from-blue-50 to-white':
                                toast.type === 'info',
                            'bg-linear-to-r from-red-50 to-white':
                                toast.type === 'error',
                        }"
                    >
                        <template x-if="!toast.html">
                            <div
                                class="text-text-main relative flex w-full items-center gap-3 pr-4 text-sm font-medium"
                            >
                                <template x-if="toast.type === 'success'">
                                    <x-lucide-circle-check
                                        class="text-success mt-0.5 h-4.5 w-4.5 shrink-0"
                                    />
                                </template>
                                <template x-if="toast.type === 'warning'">
                                    <x-lucide-alert-triangle
                                        class="text-warning mt-0.5 h-4.5 w-4.5 shrink-0"
                                    />
                                </template>
                                <template x-if="toast.type === 'info'">
                                    <x-lucide-info
                                        class="text-info mt-0.5 h-4.5 w-4.5 shrink-0"
                                    />
                                </template>
                                <template x-if="toast.type === 'error'">
                                    <x-lucide-x-circle
                                        class="text-error mt-0.5 h-4.5 w-4.5 shrink-0"
                                    />
                                </template>

                                <div class="flex-1">
                                    <p
                                        class="text-sm font-medium"
                                        x-text="toast.message"
                                    ></p>
                                    <p
                                        x-show="toast.description"
                                        class="mt-1 text-xs opacity-70"
                                        x-text="toast.description"
                                    ></p>
                                </div>
                            </div>
                        </template>
                        <template x-if="toast.html">
                            <div x-html="toast.html" class="w-full"></div>
                        </template>

                        <span
                            @click="burnToast(toast.id)"
                            class="text-text-muted absolute right-0 mr-2.5 cursor-pointer rounded-full p-1.5 hover:bg-gray-50 hover:text-gray-500"
                            :class="{
                                'top-1/2 -translate-y-1/2':
                                    !toast.description && !toast.html,
                                'top-0 mt-2.5': toast.description || toast.html,
                            }"
                        >
                            <x-lucide-x class="h-4 w-4" />
                        </span>
                    </span>
                </li>
            </template>
        </ul>
    </template>
</div>
