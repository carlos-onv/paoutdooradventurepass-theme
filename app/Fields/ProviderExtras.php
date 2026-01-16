<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class ProviderExtras extends Field
{
    public function fields(): array
    {
        $fields = Builder::make('provider_extras', [
            'label_placement' => 'left',
        ]);

        $fields
            ->setLocation('post_type', '==', 'wpsl_stores');

        $fields
            ->addGallery('photos', [
                'label' => __('Photos', 'paoa'),
                'instructions' => __(
                    'The first three photos are shown on the Provider\'s ' .
                    'details view in the header area. The first photo will be ' .
                    'displayed as the main image.',
                    'paoa'
                ),
                'return_format' => 'array',
                'mime_types' => 'png, jpg, jpeg, webp, avif',
            ])
            ->addImage('logo', [
                'label' => __('Logo', 'paoa'),
                'return_format' => 'array',
                'preview_size' => 'medium',
                'mime_types' => 'png, jpg, jpeg, webp, avif',
            ])
            ->addNumber('code', [
                'label' => __('Code', 'paoa'),
                'instructions' => __('For internal refrerence.', 'paoa'),
                'min' => 100,
            ])
        ;

        return $fields->build();
    }
}
