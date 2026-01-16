<?php

namespace App\Fields;

use App\Fields\Partials\IconPartial;
use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class IconField extends Field
{
    public function fields()
    {
        $fields = Builder::make('icon', [
            'title' => '',
        ]);

        $fields
            ->setLocation('taxonomy', '==', 'activity')
            ->or('taxonomy', '==', 'wpsl_store_category');

        $fields
            ->addPartial(IconPartial::class)
        ;

        return $fields->build();
    }
}
