<?php

namespace App\Admin;

class ThemeSettings
{
    public function register(): void
    {
        add_action('admin_menu', [$this, 'registerPage']);
        add_action('admin_init', [$this, 'registerSettings']);
    }

    public function registerPage(): void
    {
        add_options_page(
            'Theme Settings',
            'Theme Settings',
            'manage_options',
            'theme-settings',
            [$this, 'renderPage']
        );
    }

    public function registerSettings(): void
    {
        register_setting('theme_settings', 'theme_logo');

        add_settings_section(
            'theme_general',
            'General',
            '__return_false',
            'theme-settings'
        );

        add_settings_field(
            'theme_logo',
            'Logo URL',
            [$this, 'renderLogoField'],
            'theme-settings',
            'theme_general'
        );
    }

    public function renderLogoField(): void
    {
        ?>
        <input
            type="text"
            name="theme_logo"
            value="<?= esc_attr(get_option('theme_logo')) ?>"
            class="regular-text"
        >
        <?php
    }

    public function renderPage(): void
    {
        ?>
        <div class="wrap">
            <h1>Theme Settings</h1>

            <form method="post" action="options.php">
                <?php
                settings_fields('theme_settings');
                do_settings_sections('theme-settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}