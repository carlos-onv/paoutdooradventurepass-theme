<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        add_filter('map_meta_cap', [$this, 'allowPrivacyPageEdit'], 1, 4);
    }

    /**
     * Allow Editors to edit Privacy Policy page.
     *
     * @link https://wordpress.stackexchange.com/a/325784
     * @link https://gist.github.com/anthonyboutinov/3fe56de68acedf9be7c162b8730f09a9
     */
    public function allowPrivacyPageEdit(array $caps, string $cap, int $user_id, array $args): array
    {
        $user_meta = get_userdata($user_id);

        if (!$user_meta) {
            return $caps;
        }

        if ('manage_privacy_options' !== $cap) {
            return $caps;
        }

        if (!array_intersect(['editor', 'administrator'], $user_meta->roles)) {
            return $caps;
        }

        $manage_name = is_multisite() ? 'manage_network' : 'manage_options';
        $caps = array_diff($caps, [ $manage_name ]);

        return $caps;
    }
}
