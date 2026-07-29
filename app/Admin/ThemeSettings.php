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
        register_setting('theme_settings', 'cta_1_text');
        register_setting('theme_settings', 'cta_1_url');
        register_setting('theme_settings', 'cta_2_text');
        register_setting('theme_settings', 'cta_2_url');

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

        add_settings_field(
            'cta_1_text',
            'CTA Button 1 Text',
            [$this, 'renderCta1TextField'],
            'theme-settings',
            'theme_general'
        );

        add_settings_field(
            'cta_1_url',
            'CTA Button 1 URL',
            [$this, 'renderCta1UrlField'],
            'theme-settings',
            'theme_general'
        );

        add_settings_field(
            'cta_2_text',
            'CTA Button 2 Text',
            [$this, 'renderCta2TextField'],
            'theme-settings',
            'theme_general'
        );

        add_settings_field(
            'cta_2_url',
            'CTA Button 2 URL',
            [$this, 'renderCta2UrlField'],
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

    public function renderCta1TextField(): void
    {
        ?>
        <input
            type="text"
            name="cta_1_text"
            value="<?= esc_attr(get_option('cta_1_text')) ?>"
            class="regular-text"
        >
        <?php
    }

    public function renderCta1UrlField(): void
    {
        ?>
        <input
            type="url"
            name="cta_1_url"
            value="<?= esc_url(get_option('cta_1_url')) ?>"
            class="regular-text"
        >
        <?php
    }

    public function renderCta2TextField(): void
    {
        ?>
        <input
            type="text"
            name="cta_2_text"
            value="<?= esc_attr(get_option('cta_2_text')) ?>"
            class="regular-text"
        >
        <?php
    }

    public function renderCta2UrlField(): void
    {
        ?>
        <input
            type="url"
            name="cta_2_url"
            value="<?= esc_url(get_option('cta_2_url')) ?>"
            class="regular-text"
        >
        <?php
    }
}