<?php

namespace App\View\Components;

use Illuminate\View\View;
use Roots\Acorn\View\Component;

class Date extends Component
{
    public function __construct(
        public ?string $format = null,
        public ?string $dateTime = null,
        public ?string $date = null,
    ) {
        $this->format = $format ?? $this->getFormat();
        $this->dateTime = $dateTime ?? $this->getDateTime();
        $this->date = $date ?? $this->getDate();
    }

    private function getFormat(): string
    {
        return get_option('date_format');
    }

    private function getDateTime(): ?string
    {
        return get_post_time('c', true) ?: null;
    }

    private function getDate(): ?string
    {
        return get_the_date($this->format) ?: null;
    }

    public function render(): View|string
    {
        return $this->view('components.date');
    }
}
