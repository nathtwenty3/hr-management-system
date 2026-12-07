<?php

namespace App\View\Components;

use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DatePicker extends Component
{
    public ?string $label;
    public string $name;
    public string $id;
    public string $format;
    public string $placeholder;
    public bool $disabled;
    public string $displayValue;
    public int $initialYear;
    public int $initialMonth; // 0-indexed
    public int $initialDay;

    protected const FORMATS = [
        'M d, Y' => 'M d, Y',
        'MM-DD-YYYY' => 'm-d-Y',
        'DD-MM-YYYY' => 'd-m-Y',
        'YYYY-MM-DD' => 'Y-m-d',
        'D d M, Y' => 'D d M, Y',
    ];

    public function __construct(
        string $name,
        ?string $id = null,
        ?string $label = null,
        mixed $value = null,
        string $format = 'M d, Y',
        string $placeholder = 'Select date',
        bool $disabled = false,
    ) {
        $this->name = $name;
        $this->id = $id ?? $name;
        $this->label = $label;
        $this->format = array_key_exists($format, self::FORMATS) ? $format : 'M d, Y';
        $this->placeholder = $placeholder;
        $this->disabled = $disabled;

        $date = $value ? Carbon::parse($value) : Carbon::today();

        $this->displayValue = $date->format(self::FORMATS[$this->format]);
        $this->initialYear = (int) $date->year;
        $this->initialMonth = (int) $date->month - 1;
        $this->initialDay = (int) $date->day;
    }

    public function render(): View
    {
        return view('components.date-picker');
    }
}
