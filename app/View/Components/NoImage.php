<?php

namespace App\View\Components;

use Illuminate\View\View;
use Roots\Acorn\View\Component;

class NoImage extends Component
{
    public function __construct(
        public ?string $ratio = null,
        public ?string $label = null,
    ) {
        $this->ratio = $ratio ?? '1:1';
        $this->label = $label ?? __('No Image Available', 'paoa');
    }

    public function render(): View|string
    {
        return $this->view('components.no-image');
    }
}
