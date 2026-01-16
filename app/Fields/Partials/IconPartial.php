<?php

namespace App\Fields\Partials;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Partial;

class IconPartial extends Partial
{
    public function fields()
    {
        $fields = Builder::make('icon');

        $fields
            ->addImage('iconId', [
                'label' => __('Icon', 'paoa'),
                'return_format' => 'id',
                'mime_types' => 'svg',
            ])
        ;

        return $fields;
    }
}
