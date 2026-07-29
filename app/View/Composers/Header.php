<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Header extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var string[]
     */
    protected static $views = [
        'sections.header'
    ];

    public function with() {
        return [
            'btn_url' => get_option('cta_1_url'),
            'btn_label' => get_option('cta_1_text'),
            'btn2_url' => get_option('cta_2_url'),
            'btn2_label' => get_option('cta_2_text'),
        ];
    }
}
