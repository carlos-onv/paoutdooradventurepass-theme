<?php

namespace App\Options;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Options as Field;

class HeaderOptions extends Field
{
    /** @var string The option page menu name. */
    public $name = 'Header';

    /** @var string The option page menu slug. */
    public $slug = 'header';

    /** @var string The option page document title. */
    public $title = 'Header';

    /** @var string The option page permission capability. */
    public $capability = 'edit_theme_options';

    /** @var int The option page menu position. */
    public $position = 40;

    /** @var bool The option page visibility in the admin menu. */
    public $menu = true;

    /** @var string The slug of another admin page to be used as a parent. */
    public $parent = 'themes.php';

    /** @var string The option page menu icon. */
    public $icon = null;

    /** @var bool Redirect to the first child page if one exists. */
    public $redirect = true;

    /** @var string|int The post ID to save and load values from. */
    public $post = 'options';

    /** @var bool The option page autoload setting. */
    public $autoload = true;

    /** @var array The additional option page settings. */
    public $settings = [];

    /**
     * Localized text displayed on the submit button.
     */
    public function updateButton(): string
    {
        return __('Update', 'paoa');
    }

    /**
     * Localized text displayed after form submission.
     */
    public function updatedMessage(): string
    {
        return __('Header Updated', 'paoa');
    }

    /**
     * The option page field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('header', [
            'label_placement' => 'left',
            'style' => 'seamless',
        ]);

        $fields
            ->addText('bannerText', [
                'label' => __('Banner Text', 'paoa'),
                'required' => true,
                'default_value' => 'Pennsylvania\'s Only Outdoor Adventure Pass for 4th & 5th Graders!',
                'maxlength' => 72,
            ])
        ;

        return $fields->build();
    }
}
