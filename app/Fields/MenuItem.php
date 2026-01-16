<?php

namespace App\Fields;

use App\Fields\Partials\IconPartial;
use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class MenuItem extends Field
{
    public function fields()
    {
        $fields = Builder::make('menu_field');

        $fields
            ->addPartial(IconPartial::class)
            ->setLocation('nav_menu_item', '==', 'all')
        ;

        return $fields->build();
    }
}
