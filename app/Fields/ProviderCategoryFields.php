<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class ProviderCategoryFields extends Field
{
    public function fields(): array
    {
        $fields = Builder::make('provider_category', [
            'label_placement' => 'left',
            'style' => 'seamless',
        ]);

        $fields
            ->setLocation('taxonomy', '==', 'wpsl_store_category');

        $fields
            ->addText('subtitle', [
                'label' => __('Subtitle', 'paoa'),
            ])
        ;

        return $fields->build();
    }
}
