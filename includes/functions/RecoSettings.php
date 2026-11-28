<?php

namespace Reco;

class RecoSettings
{
    /**
     * Option key to save settings
     *
     * @var string
     */
    protected static $option_key = '_reco_settings';
    protected static $license_key = '_reco_license';

    /** Allowed values for the "Convert" setting. 'pngtojpg' only converts PNG files. */
    public const CONVERT_VALUES = ['none', 'pngtojpg', 'jpeg', 'png', 'webp'];

    /** Allowed resize methods. */
    public const METHOD_VALUES = ['scale', 'contain', 'cover'];

    /**
     * Default settings
     *
     * @var array
     */
    protected static $defaults = array(
        'ignoredroles' => '',
        'enableresize' => true
    );
    /**
     * Get saved settings
     *
     * @return array
     */
    public static function getSettings($plain = false)
    {
        $saved = get_option(self::$option_key, array());
        // if (!is_array($saved) || !empty($saved)) {
        //     return self::$defaults;
        // }

        if ($plain) {
            return $saved;
        }

        return wp_send_json(wp_parse_args($saved, self::$defaults));
    }
    public static function saveSettings($settings)
    {
        update_option(self::$option_key, $settings);
    }

    /**
     * Public post types that can have their own settings, as slug => post type object.
     */
    public static function postTypes(): array
    {
        $postTypes = get_post_types(array('public' => true), 'objects');
        unset($postTypes['attachment']);
        return $postTypes;
    }

    /**
     * Cleans the image options sent by the settings page.
     * Only 'general' and public post types are kept, every field is validated.
     *
     * @param mixed $options [ [ slug => options ] ]
     */
    public static function sanitizeImageOptions($options): array
    {
        $source = (is_array($options) && isset($options[0]) && is_array($options[0])) ? $options[0] : [];
        $clean = [];
        foreach (array_merge(['general'], array_keys(self::postTypes())) as $slug) {
            if (isset($source[$slug]) && is_array($source[$slug])) {
                $clean[$slug] = self::sanitizeImageOption($source[$slug], $slug === 'general');
            }
        }
        return [$clean];
    }

    /** Keeps only role slugs that exist. */
    public static function sanitizeIgnoredRoles($roles): string
    {
        $existing = array_keys(wp_roles()->roles);
        $roles = array_map('sanitize_key', explode(',', (string) $roles));
        return implode(',', array_intersect($roles, $existing));
    }

    /**
     * Options for one form (general or a post type), normalized.
     * Also accepts settings saved by older versions (boolean convert, 'none' as method).
     */
    public static function sanitizeImageOption(array $option, bool $isGeneral): array
    {
        return [
            'enabled' => $isGeneral ? true : rest_sanitize_boolean($option['enabled'] ?? false),
            'width' => self::sanitizeDimension($option['width'] ?? ''),
            'height' => self::sanitizeDimension($option['height'] ?? ''),
            'enableResizeDimensions' => rest_sanitize_boolean($option['enableResizeDimensions'] ?? false),
            'convert' => self::normalizeConvert($option['convert'] ?? 'none'),
            'compression' => max(0, min(10, (int) ($option['compression'] ?? 0))),
            'method' => self::normalizeMethod($option['method'] ?? 'scale'),
            'background' => (string) sanitize_hex_color((string) ($option['background'] ?? '')),
        ];
    }

    public static function normalizeConvert($value): string
    {
        // Before 1.1.0 the free version saved a boolean for "Convert PNG to JPG"
        if ($value === true || $value === 'true' || $value === 1 || $value === '1') {
            return 'pngtojpg';
        }
        if (!is_string($value)) {
            return 'none';
        }
        $value = $value === 'jpg' ? 'jpeg' : strtolower($value);
        return in_array($value, self::CONVERT_VALUES, true) ? $value : 'none';
    }

    public static function normalizeMethod($value): string
    {
        // The premium addon saved 'none' for scale
        return in_array($value, self::METHOD_VALUES, true) ? $value : 'scale';
    }

    private static function sanitizeDimension($value): string
    {
        $value = is_numeric($value) ? (int) $value : 0;
        return $value > 0 ? (string) $value : '';
    }

    /**
     * Options that apply to uploads for a post type: the post type's own options when
     * they are enabled, otherwise the general options. Null when nothing is set.
     */
    public static function imageOptionsFor($settings, ?string $postType): ?array
    {
        $all = (is_array($settings) && isset($settings['imageoptions'][0]) && is_array($settings['imageoptions'][0]))
            ? $settings['imageoptions'][0]
            : [];

        if ($postType && $postType !== 'general' && isset($all[$postType]) && is_array($all[$postType])) {
            $own = self::sanitizeImageOption($all[$postType], false);
            if ($own['enabled']) {
                return $own;
            }
        }

        return (isset($all['general']) && is_array($all['general'])) ? self::sanitizeImageOption($all['general'], true) : null;
    }

    /**
     * Options to apply for the current user and post type, or null when resizing is
     * off or the current user has an ignored role.
     */
    public static function activeImageOptions(?string $postType): ?array
    {
        $settings = self::getSettings(true);
        if (!is_array($settings) || empty($settings['enableresize'])) {
            return null;
        }

        if (self::currentUserIsIgnored((string) ($settings['ignoredroles'] ?? ''))) {
            return null;
        }

        return self::imageOptionsFor($settings, $postType);
    }

    /**
     * Data for the upload script. Everything is resolved here, so the page only gets
     * the options that apply, not the user object or the full settings.
     */
    public static function clientConfig(): array
    {
        $postType = null;
        if (function_exists('get_current_screen')) {
            $screen = get_current_screen();
            $postType = $screen->post_type ?? null;
        }

        $options = self::activeImageOptions($postType ?: null);
        return [
            'active' => $options !== null,
            'options' => $options ?? new \stdClass(),
        ];
    }

    private static function currentUserIsIgnored(string $ignoredRoles): bool
    {
        $ignored = array_filter(array_map('trim', explode(',', $ignoredRoles)));
        if (!$ignored || !function_exists('wp_get_current_user')) {
            return false;
        }

        return (bool) array_intersect($ignored, (array) wp_get_current_user()->roles);
    }
}
