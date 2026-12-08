{{-- @once
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
@endonce

<div
    class="w-full"
    x-data="{
        datePickerOpen: false,
        datePickerValue: '',
        datePickerFormat: 'M d, Y',
        datePickerMonth: 0,
        datePickerYear: 0,
        datePickerDay: 0,
        datePickerDaysInMonth: [],
        datePickerBlankDaysInMonth: [],
        datePickerMonthNames: [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December',
        ],
        datePickerDays: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],

        datePickerDayClicked(day) {
            let selectedDate = new Date(
                this.datePickerYear,
                this.datePickerMonth,
                day,
            );
            this.datePickerDay = day;
            this.datePickerValue = this.datePickerFormatDate(selectedDate);
            this.datePickerOpen = false;
            this.$nextTick(() => {
                this.$refs.datePickerInput.dispatchEvent(
                    new Event('input', { bubbles: true }),
                );
                this.$refs.datePickerInput.dispatchEvent(
                    new Event('change', { bubbles: true }),
                );
            });
        },

        datePickerPreviousMonth() {
            if (this.datePickerMonth == 0) {
                this.datePickerYear--;
                this.datePickerMonth = 12;
            }
            this.datePickerMonth--;
            this.datePickerCalculateDays();
        },

        datePickerNextMonth() {
            if (this.datePickerMonth == 11) {
                this.datePickerMonth = 0;
                this.datePickerYear++;
            } else {
                this.datePickerMonth++;
            }
            this.datePickerCalculateDays();
        },

        datePickerIsSelectedDate(day) {
            const d = new Date(this.datePickerYear, this.datePickerMonth, day);
            return this.datePickerValue === this.datePickerFormatDate(d);
        },

        datePickerIsToday(day) {
            const today = new Date();
            const d = new Date(this.datePickerYear, this.datePickerMonth, day);
            return today.toDateString() === d.toDateString();
        },

        datePickerCalculateDays() {
            let daysInMonth = new Date(
                this.datePickerYear,
                this.datePickerMonth + 1,
                0,
            ).getDate();
            let dayOfWeek = new Date(
                this.datePickerYear,
                this.datePickerMonth,
            ).getDay();
            let blankdaysArray = [];
            for (let i = 1; i <= dayOfWeek; i++) blankdaysArray.push(i);
            let daysArray = [];
            for (let i = 1; i <= daysInMonth; i++) daysArray.push(i);
            this.datePickerBlankDaysInMonth = blankdaysArray;
            this.datePickerDaysInMonth = daysArray;
        },

        datePickerFormatDate(date) {
            let formattedDay = this.datePickerDays[date.getDay()];
            let formattedDate = ('0' + date.getDate()).slice(-2);
            let formattedMonth = this.datePickerMonthNames[date.getMonth()];
            let formattedMonthShortName = this.datePickerMonthNames[
                date.getMonth()
            ].substring(0, 3);
            let formattedMonthInNumber = (
                '0' +
                (parseInt(date.getMonth()) + 1)
            ).slice(-2);
            let formattedYear = date.getFullYear();

            if (this.datePickerFormat === 'M d, Y')
                return `${formattedMonthShortName} ${formattedDate}, ${formattedYear}`;
            if (this.datePickerFormat === 'MM-DD-YYYY')
                return `${formattedMonthInNumber}-${formattedDate}-${formattedYear}`;
            if (this.datePickerFormat === 'DD-MM-YYYY')
                return `${formattedDate}-${formattedMonthInNumber}-${formattedYear}`;
            if (this.datePickerFormat === 'YYYY-MM-DD')
                return `${formattedYear}-${formattedMonthInNumber}-${formattedDate}`;
            if (this.datePickerFormat === 'D d M, Y')
                return `${formattedDay} ${formattedDate} ${formattedMonthShortName} ${formattedYear}`;

            return `${formattedMonth} ${formattedDate}, ${formattedYear}`;
        },

        datePickerParseInput(revert = false) {
            const v = (this.datePickerValue || '').trim();
            const months = this.datePickerMonthNames;
            const shorts = months.map((m) => m.slice(0, 3));
            const toMonth = (s) => {
                if (!s) return -1;
                const t = s.toLowerCase();
                let i = months.findIndex((m) => m.toLowerCase() === t);
                return i !== -1
                    ? i
                    : shorts.findIndex((m) => m.toLowerCase() === t);
            };
            const valid = (y, m, d) => {
                if (
                    !Number.isFinite(y) ||
                    !Number.isFinite(m) ||
                    !Number.isFinite(d)
                )
                    return null;
                if (y < 1900 || y > 2200 || m < 0 || m > 11 || d < 1 || d > 31)
                    return null;
                const dt = new Date(y, m, d);
                return dt.getFullYear() === y &&
                    dt.getMonth() === m &&
                    dt.getDate() === d
                    ? dt
                    : null;
            };

            let dt = null,
                m;
            const f = this.datePickerFormat;
            if (
                f === 'YYYY-MM-DD' &&
                (m = v.match(/^(\d{4})[-/](\d{1,2})[-/](\d{1,2})$/))
            ) {
                dt = valid(+m[1], +m[2] - 1, +m[3]);
            } else if (
                f === 'MM-DD-YYYY' &&
                (m = v.match(/^(\d{1,2})[-/](\d{1,2})[-/](\d{4})$/))
            ) {
                dt = valid(+m[3], +m[1] - 1, +m[2]);
            } else if (
                f === 'DD-MM-YYYY' &&
                (m = v.match(/^(\d{1,2})[-/](\d{1,2})[-/](\d{4})$/))
            ) {
                dt = valid(+m[3], +m[2] - 1, +m[1]);
            } else if (
                f === 'D d M, Y' &&
                (m = v.match(
                    /^[A-Za-z]+\s+(\d{1,2})\s+([A-Za-z]+),?\s+(\d{4})$/,
                ))
            ) {
                dt = valid(+m[3], toMonth(m[2]), +m[1]);
            } else if (
                f === 'M d, Y' &&
                (m = v.match(/^([A-Za-z]+)\s+(\d{1,2}),?\s+(\d{4})$/))
            ) {
                dt = valid(+m[3], toMonth(m[1]), +m[2]);
            }

            if (dt) {
                this.datePickerYear = dt.getFullYear();
                this.datePickerMonth = dt.getMonth();
                this.datePickerDay = dt.getDate();
                this.datePickerCalculateDays();
                this.datePickerValue = this.datePickerFormatDate(dt);
            } else if (revert) {
                this.datePickerValue = this.datePickerFormatDate(
                    new Date(
                        this.datePickerYear,
                        this.datePickerMonth,
                        this.datePickerDay,
                    ),
                );
            }
        },

        datePickerOpenPicker() {
            this.datePickerParseInput(false);
            this.datePickerOpen = true;
            this.$nextTick(() => this.$refs.datePickerInput.focus());
        },

        datePickerToggle() {
            if (this.datePickerOpen) this.datePickerOpen = false;
            else this.datePickerOpenPicker();
        },
    }"
    x-init="
        datePickerValue = $el.dataset.initialValue || '';
        datePickerFormat = $el.dataset.format || 'M d, Y';
        datePickerYear = Number($el.dataset.year);
        datePickerMonth = Number($el.dataset.month);
        datePickerDay = Number($el.dataset.day);
        datePickerCalculateDays();
    "
    data-initial-value="{{ $displayValue }}"
    data-format="{{ $format }}"
    data-year="{{ $initialYear }}"
    data-month="{{ $initialMonth }}"
    data-day="{{ $initialDay }}"
    x-cloak
>
    <div class="w-full">
        @if ($label)
            <label
                for="{{ $id }}"
                class="text-text-muted mb-1 block text-sm font-medium"
                >{{ $label }}</label
            >
        @endif

        <div class="relative w-[17rem]" @click.outside="datePickerOpen = false">
            <input
                x-ref="datePickerInput"
                type="text"
                id="{{ $id }}"
                name="{{ $name }}"
                x-model="datePickerValue"
                @blur="datePickerParseInput(false)"
                @keydown.escape="datePickerOpen = false"
                @click="datePickerOpenPicker()"
                placeholder="{{ $placeholder }}"
                autocomplete="off"
                @disabled ($disabled)
                {{
                    $attributes->merge([
                        "class" =>
                            "w-full rounded border-border bg-bg text-text-main placeholder:text-text-muted pr-10 pl-4 py-1.5 text-sm ring-1 ring-gray-400 outline-none focus:ring-primary disabled:opacity-50",
                    ])
                }}
            />

            <button
                type="button"
                tabindex="-1"
                @click="datePickerToggle()"
                class="text-text-muted hover:text-text-main absolute inset-y-0 right-0 flex items-center px-3"
            >
                <x-lucide-calendar class="h-4 w-4" />
            </button>

            <div
                x-show="datePickerOpen"
                x-transition
                class="bg-bg border-border absolute top-0 left-0 z-20 mt-11 w-[17rem] max-w-lg rounded border p-4 antialiased shadow"
            >
                <div class="mb-2 flex items-center justify-between">
                    <div>
                        <span
                            x-text="datePickerMonthNames[datePickerMonth]"
                            class="text-text-main text-lg font-semibold"
                        ></span>
                        <span
                            x-text="datePickerYear"
                            class="text-text-muted ml-1 text-lg font-normal"
                        ></span>
                    </div>
                    <div>
                        <button
                            @click="datePickerPreviousMonth()"
                            type="button"
                            class="text-text-muted hover:text-text-main hover:bg-bg-alt inline-flex cursor-pointer rounded p-1"
                        >
                            <x-lucide-chevron-left class="h-5 w-5" />
                        </button>
                        <button
                            @click="datePickerNextMonth()"
                            type="button"
                            class="text-text-muted hover:text-text-main hover:bg-bg-alt inline-flex cursor-pointer rounded p-1"
                        >
                            <x-lucide-chevron-right class="h-5 w-5" />
                        </button>
                    </div>
                </div>

                <div class="mb-3 grid grid-cols-7">
                    <template
                        x-for="(day, index) in datePickerDays"
                        :key="index"
                    >
                        <div class="px-0.5">
                            <div
                                x-text="day"
                                class="text-text-main text-center text-xs font-medium"
                            ></div>
                        </div>
                    </template>
                </div>

                <div class="grid grid-cols-7">
                    <template x-for="blankDay in datePickerBlankDaysInMonth">
                        <div
                            class="border border-transparent p-1 text-center text-sm"
                        ></div>
                    </template>
                    <template
                        x-for="(day, dayIndex) in datePickerDaysInMonth"
                        :key="dayIndex"
                    >
                        <div class="mb-1 aspect-square px-0.5">
                            <div
                                x-text="day"
                                @click="datePickerDayClicked(day)"
                                :class="{
                                    'bg-bg-alt text-text-main ring-1 ring-primary':
                                        datePickerIsToday(day) === true &&
                                        datePickerIsSelectedDate(day) === false,
                                    'text-text-main hover:bg-bg-alt':
                                        datePickerIsToday(day) === false &&
                                        datePickerIsSelectedDate(day) === false,
                                    'bg-primary text-white hover:bg-primary-hover':
                                        datePickerIsSelectedDate(day) === true,
                                }"
                                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded text-sm leading-none"
                            ></div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        @error ($name)
            <p class="text-error mt-1 text-sm">{{ $message }}</p>
        @enderror
    </div>
</div> --}}

@once
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
@endonce

<div
    class="w-full"
    x-data="{
        datePickerOpen: false,
        datePickerValue: '',
        datePickerFormat: 'M d, Y',
        datePickerMonth: 0,
        datePickerYear: 0,
        datePickerDay: 0,
        datePickerDaysInMonth: [],
        datePickerBlankDaysInMonth: [],
        datePickerMonthNames: [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December',
        ],
        datePickerDays: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],

        datePickerDayClicked(day) {
            let selectedDate = new Date(
                this.datePickerYear,
                this.datePickerMonth,
                day,
            );
            this.datePickerDay = day;
            this.datePickerValue = this.datePickerFormatDate(selectedDate);
            this.datePickerOpen = false;
            this.$nextTick(() => {
                this.$refs.datePickerInput.dispatchEvent(
                    new Event('input', { bubbles: true }),
                );
                this.$refs.datePickerInput.dispatchEvent(
                    new Event('change', { bubbles: true }),
                );
            });
        },

        datePickerPreviousMonth() {
            if (this.datePickerMonth == 0) {
                this.datePickerYear--;
                this.datePickerMonth = 12;
            }
            this.datePickerMonth--;
            this.datePickerCalculateDays();
        },

        datePickerNextMonth() {
            if (this.datePickerMonth == 11) {
                this.datePickerMonth = 0;
                this.datePickerYear++;
            } else {
                this.datePickerMonth++;
            }
            this.datePickerCalculateDays();
        },

        datePickerIsSelectedDate(day) {
            const d = new Date(this.datePickerYear, this.datePickerMonth, day);
            return this.datePickerValue === this.datePickerFormatDate(d);
        },

        datePickerIsToday(day) {
            const today = new Date();
            const d = new Date(this.datePickerYear, this.datePickerMonth, day);
            return today.toDateString() === d.toDateString();
        },

        datePickerCalculateDays() {
            let daysInMonth = new Date(
                this.datePickerYear,
                this.datePickerMonth + 1,
                0,
            ).getDate();
            let dayOfWeek = new Date(
                this.datePickerYear,
                this.datePickerMonth,
            ).getDay();
            let blankdaysArray = [];
            for (let i = 1; i <= dayOfWeek; i++) blankdaysArray.push(i);
            let daysArray = [];
            for (let i = 1; i <= daysInMonth; i++) daysArray.push(i);
            this.datePickerBlankDaysInMonth = blankdaysArray;
            this.datePickerDaysInMonth = daysArray;
        },

        datePickerFormatDate(date) {
            let formattedDay = this.datePickerDays[date.getDay()];
            let formattedDate = ('0' + date.getDate()).slice(-2);
            let formattedMonth = this.datePickerMonthNames[date.getMonth()];
            let formattedMonthShortName = this.datePickerMonthNames[
                date.getMonth()
            ].substring(0, 3);
            let formattedMonthInNumber = (
                '0' +
                (parseInt(date.getMonth()) + 1)
            ).slice(-2);
            let formattedYear = date.getFullYear();

            if (this.datePickerFormat === 'M d, Y')
                return `${formattedMonthShortName} ${formattedDate}, ${formattedYear}`;
            if (this.datePickerFormat === 'MM-DD-YYYY')
                return `${formattedMonthInNumber}-${formattedDate}-${formattedYear}`;
            if (this.datePickerFormat === 'DD-MM-YYYY')
                return `${formattedDate}-${formattedMonthInNumber}-${formattedYear}`;
            if (this.datePickerFormat === 'YYYY-MM-DD')
                return `${formattedYear}-${formattedMonthInNumber}-${formattedDate}`;
            if (this.datePickerFormat === 'D d M, Y')
                return `${formattedDay} ${formattedDate} ${formattedMonthShortName} ${formattedYear}`;

            return `${formattedMonth} ${formattedDate}, ${formattedYear}`;
        },

        datePickerParseInput(revert = false) {
            const v = (this.datePickerValue || '').trim();
            const months = this.datePickerMonthNames;
            const shorts = months.map((m) => m.slice(0, 3));
            const toMonth = (s) => {
                if (!s) return -1;
                const t = s.toLowerCase();
                let i = months.findIndex((m) => m.toLowerCase() === t);
                return i !== -1
                    ? i
                    : shorts.findIndex((m) => m.toLowerCase() === t);
            };
            const valid = (y, m, d) => {
                if (
                    !Number.isFinite(y) ||
                    !Number.isFinite(m) ||
                    !Number.isFinite(d)
                )
                    return null;
                if (y < 1900 || y > 2200 || m < 0 || m > 11 || d < 1 || d > 31)
                    return null;
                const dt = new Date(y, m, d);
                return dt.getFullYear() === y &&
                    dt.getMonth() === m &&
                    dt.getDate() === d
                    ? dt
                    : null;
            };

            let dt = null,
                m;
            const f = this.datePickerFormat;
            if (
                f === 'YYYY-MM-DD' &&
                (m = v.match(/^(\d{4})[-/](\d{1,2})[-/](\d{1,2})$/))
            ) {
                dt = valid(+m[1], +m[2] - 1, +m[3]);
            } else if (
                f === 'MM-DD-YYYY' &&
                (m = v.match(/^(\d{1,2})[-/](\d{1,2})[-/](\d{4})$/))
            ) {
                dt = valid(+m[3], +m[1] - 1, +m[2]);
            } else if (
                f === 'DD-MM-YYYY' &&
                (m = v.match(/^(\d{1,2})[-/](\d{1,2})[-/](\d{4})$/))
            ) {
                dt = valid(+m[3], +m[2] - 1, +m[1]);
            } else if (
                f === 'D d M, Y' &&
                (m = v.match(
                    /^[A-Za-z]+\s+(\d{1,2})\s+([A-Za-z]+),?\s+(\d{4})$/,
                ))
            ) {
                dt = valid(+m[3], toMonth(m[2]), +m[1]);
            } else if (
                f === 'M d, Y' &&
                (m = v.match(/^([A-Za-z]+)\s+(\d{1,2}),?\s+(\d{4})$/))
            ) {
                dt = valid(+m[3], toMonth(m[1]), +m[2]);
            }

            if (dt) {
                this.datePickerYear = dt.getFullYear();
                this.datePickerMonth = dt.getMonth();
                this.datePickerDay = dt.getDate();
                this.datePickerCalculateDays();
                this.datePickerValue = this.datePickerFormatDate(dt);
            } else if (revert) {
                this.datePickerValue = this.datePickerFormatDate(
                    new Date(
                        this.datePickerYear,
                        this.datePickerMonth,
                        this.datePickerDay,
                    ),
                );
            }
        },

        datePickerOpenPicker() {
            if (this.$el.dataset.disabled === 'true') return;
            this.datePickerOpen = true;
        },

        datePickerToggle() {
            if (this.$el.dataset.disabled === 'true') return;
            if (this.datePickerOpen) this.datePickerOpen = false;
            else this.datePickerOpenPicker();
        },
    }"
    x-init="
        datePickerValue = $el.dataset.initialValue || '';
        datePickerFormat = $el.dataset.format || 'M d, Y';
        datePickerYear = Number($el.dataset.year);
        datePickerMonth = Number($el.dataset.month);
        datePickerDay = Number($el.dataset.day);
        datePickerCalculateDays();
    "
    data-initial-value="{{ $displayValue }}"
    data-format="{{ $format }}"
    data-year="{{ $initialYear }}"
    data-month="{{ $initialMonth }}"
    data-day="{{ $initialDay }}"
    data-disabled="{{ $disabled ? 'true' : 'false' }}"
    x-cloak
>
    <div class="w-full">
        @if ($label)
            <label
                for="{{ $id }}"
                class="text-text-muted mb-1 block text-sm font-medium"
                >{{ $label }}</label
            >
        @endif

        <div class="relative w-[17rem]" @click.outside="datePickerOpen = false">
            <input
                x-ref="datePickerInput"
                type="text"
                id="{{ $id }}"
                name="{{ $name }}"
                x-model="datePickerValue"
                @click="datePickerOpenPicker()"
                @blur="datePickerParseInput(true)"
                @keydown.enter.prevent="$refs.datePickerInput.blur()"
                @keydown.escape="
                    datePickerOpen = false;
                    $refs.datePickerInput.blur();
                "
                placeholder="{{ $placeholder }}"
                autocomplete="off"
                @disabled ($disabled)
                {{
                    $attributes->merge([
                        "class" =>
                            "w-full rounded border-border bg-bg text-text-main placeholder:text-text-muted pr-10 pl-4 py-1.5 text-sm ring-1 ring-gray-400 outline-none focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50",
                    ])
                }}
            />

            <button
                type="button"
                tabindex="-1"
                @click="datePickerToggle()"
                @disabled ($disabled)
                class="text-text-muted hover:text-text-main absolute inset-y-0 right-0 flex items-center px-3 disabled:pointer-events-none"
            >
                <x-lucide-calendar class="h-4 w-4" />
            </button>

            <div
                x-show="datePickerOpen"
                x-transition
                class="bg-bg border-border absolute top-0 left-0 z-20 mt-11 w-[17rem] max-w-lg rounded border p-4 antialiased shadow"
            >
                <div class="mb-2 flex items-center justify-between">
                    <div>
                        <span
                            x-text="datePickerMonthNames[datePickerMonth]"
                            class="text-text-main text-lg font-semibold"
                        ></span>
                        <span
                            x-text="datePickerYear"
                            class="text-text-muted ml-1 text-lg font-normal"
                        ></span>
                    </div>
                    <div>
                        <button
                            @click="datePickerPreviousMonth()"
                            type="button"
                            class="text-text-muted hover:text-text-main hover:bg-bg-alt inline-flex cursor-pointer rounded p-1"
                        >
                            <x-lucide-chevron-left class="h-5 w-5" />
                        </button>
                        <button
                            @click="datePickerNextMonth()"
                            type="button"
                            class="text-text-muted hover:text-text-main hover:bg-bg-alt inline-flex cursor-pointer rounded p-1"
                        >
                            <x-lucide-chevron-right class="h-5 w-5" />
                        </button>
                    </div>
                </div>

                <div class="mb-3 grid grid-cols-7">
                    <template
                        x-for="(day, index) in datePickerDays"
                        :key="index"
                    >
                        <div class="px-0.5">
                            <div
                                x-text="day"
                                class="text-text-main text-center text-xs font-medium"
                            ></div>
                        </div>
                    </template>
                </div>

                <div class="grid grid-cols-7">
                    <template x-for="blankDay in datePickerBlankDaysInMonth">
                        <div
                            class="border border-transparent p-1 text-center text-sm"
                        ></div>
                    </template>
                    <template
                        x-for="(day, dayIndex) in datePickerDaysInMonth"
                        :key="dayIndex"
                    >
                        <div class="mb-1 aspect-square px-0.5">
                            <div
                                x-text="day"
                                @click="datePickerDayClicked(day)"
                                :class="{
                                    'bg-bg-alt text-text-main ring-1 ring-primary':
                                        datePickerIsToday(day) === true &&
                                        datePickerIsSelectedDate(day) === false,
                                    'text-text-main hover:bg-bg-alt':
                                        datePickerIsToday(day) === false &&
                                        datePickerIsSelectedDate(day) === false,
                                    'bg-primary text-white hover:bg-primary-hover':
                                        datePickerIsSelectedDate(day) === true,
                                }"
                                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded text-sm leading-none"
                            ></div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        @error ($name)
            <p class="text-error mt-1 text-sm">{{ $message }}</p>
        @enderror
    </div>
</div>
