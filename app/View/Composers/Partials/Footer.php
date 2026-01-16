<?php

namespace App\View\Composers\Partials;

use Log1x\Navi\Navi;
use Roots\Acorn\View\Composer;

class Footer extends Composer
{
    use \App\Traits\IsMenu;

    protected static $views = [
        'layouts.app.footer',
    ];

    public function with(): array
    {
        return [
            'menu' => $this->getMenu(),
            'legalName' => $this->getLegalName(),
            'socialNetworks' => $this->getSocialNetworks(),
        ];
    }

    public function getMenu(): ?array
    {
        if (!has_nav_menu('footer')) {
            return null;
        }

        $nav = (new Navi())->build('footer')->all();

        $nav = $this->filterPublished($nav);
        $nav = $this->fixSlugs($nav);

        return $nav;
    }

    public function getLegalName(): ?string
    {
        return null;
    }

    /**
     * Collect Social Media Profile URLs
     *
     * These are set in The SEO Framework plugin under
     * Schema.org Settings > Pressence tab > Connected Social Pages.
     *
     * Only specific social networks are supported, since an icon will also
     * need to be created in the theme assets.
     */
    public function getSocialNetworks(): array
    {
        $social = [];

        $options = get_option('autodescription-site-settings');

        $networks = [
            'facebook',
            'instagram',
        ];
        foreach ($networks as $network) {
            if (!empty($options["knowledge_$network"])) {
                $social[$network] = [
                    'url' => $options["knowledge_$network"],
                ];
            }
        }

        return $social;
    }
}
