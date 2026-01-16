<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

use function App\get_uniqid;

class MailChimp extends Block
{
    /** @var string $name The block name. */
    public $name = 'MailChimp';

    /** @var string $description The block description. */
    public $description = 'An embedded MailChimp sign-up form';

    /** @var string $category The block category. */
    public $category = 'widgets';

    /** @var string $icon The block icon. */
    public $icon = 'email-alt';

    /** @var array $keywords The block keywords. */
    public $keywords = ['email', 'newsletter', 'mailchimp', 'subscribe'];

    /** @var array $post_types Which post types this block may be used. */
    public $post_types = [
        'post',
        'page',
    ];

    /** @var string $mode The default block mode. */
    public $mode = 'preview';

    /** @var array $supports The supported block features. */
    public $supports = [
        'align' => false,
        'align_text' => true,
        'align_content' => false,
        'mode' => false,
        'multiple' => true,
        'jsx' => false,
    ];

    public function with(): array
    {
        return [
            'audienceId' => $this->getAudienceId(),
            'uniqid' => get_uniqid(),
        ];
    }

    public function fields(): array
    {
        $fields = Builder::make('mailchimp');

        $fields
            ->addText('audienceId', [
                'label' => __('Audience ID', 'paoa'),
                'instructions' => sprintf(
                    __('How to find the %1$s?', 'paoa'),
                    '<a href="https://mailchimp.com/help/find-audience-id/" target="_blank">Audience ID</a>'
                ),
                'required' => true,
                'default_value' => 'a5be7f6a0d',
            ])
        ;

        return $fields->build();
    }

    public function getAudienceId(): string
    {
        return get_field('audienceId');
    }
}
