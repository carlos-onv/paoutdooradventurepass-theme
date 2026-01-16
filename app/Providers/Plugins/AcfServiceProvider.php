<?php

namespace App\Providers\Plugins;

use Illuminate\Support\ServiceProvider;

class AcfServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        add_filter('acf/fields/wysiwyg/toolbars', [$this, 'modifyWysiwygToolbars']);
    }

    /**
     * Modify toolbars available to ACF Wysiwyg field.
     */
    public function modifyWysiwygToolbars($toolbars): array
    {
        $toolbars['Very Simple with Links'] = [];
        $toolbars['Very Simple with Links'][1] = ['bold', 'italic', '|', 'link', 'unlink'];

        return $toolbars;
    }
}
