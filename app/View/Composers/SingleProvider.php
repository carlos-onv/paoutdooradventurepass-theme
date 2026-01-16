<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class SingleProvider extends Composer
{
    protected static $views = [
        'single-wpsl_stores',
    ];

    public function with(): array
    {
        return [
            'logo' => $this->getLogo(),
            'photos' => $this->getPhotos(),
            'phone' => $this->getPhone(),
            'email' => $this->getEmail(),
            'url' => $this->getUrl(),
        ];
    }

    public function getLogo(): array|bool
    {
        return get_field('logo');
    }

    public function getPhotos(): ?array
    {
        $photos = get_field('photos');

        if (empty($photos)) {
            return null;
        }

        return $photos;
    }

    public function getPhone(): ?string
    {
        $phone = get_post_meta(get_the_id(), 'wpsl_phone', true);

        return $phone;
    }

    public function getEmail(): ?string
    {
        return get_post_meta(get_the_id(), 'wpsl_email', true);
    }

    public function getUrl(): ?string
    {
        return get_post_meta(get_the_id(), 'wpsl_url', true);
    }
}
