<?php

namespace App\View\Composers\Partials;

use Log1x\Navi\Navi;
use Roots\Acorn\View\Composer;

use function App\get_relative_attachment_path;

class Header extends Composer
{
    use \App\Traits\IsMenu;

    protected static $views = [
        'layouts.app.header',
    ];

    public function with(): array
    {
        return [
            'bannerText' => $this->getBannerText(),
            'menu' => $this->getMenu(),
        ];
    }

    public function getBannerText()
    {
        return get_field('bannerText', 'options');
    }

    public function getMenu(): ?array
    {
        if (!has_nav_menu('main')) {
            return null;
        }

        $nav = (new Navi())->build('main')->all();

        $nav = $this->addIcons($nav);

        return $nav;
    }

    /**
     * Inject icon into each item.
     */
    private function addIcons(array $nav): array
    {
        foreach ($nav as $id => $item) {
            $iconId = get_field('iconId', $id);

            if (!empty($iconId)) {
                $nav[$id]->iconPath = get_relative_attachment_path($iconId);
            }
        }

        return $nav;
    }
}
