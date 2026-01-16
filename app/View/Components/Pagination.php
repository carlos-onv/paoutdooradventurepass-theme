<?php

namespace App\View\Components;

use Illuminate\View\View;
use Log1x\Pagi\PagiFacade as Pagi;
use Roots\Acorn\View\Component;

class Pagination extends Component
{
    public ?string $position;

    public ?object $pagi;

    public function __construct(
        $position = null,
    ) {
        $this->position = $position;

        $this->pagi = Pagi::build();
    }

    public function render(): View|string
    {
        return $this->view('components.pagination');
    }
}
