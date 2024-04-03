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
    /**
     * Default settings
     *
     * @var array
     */
    protected static $defaults = array(
        'ignoredroles' => '',
        'enableresize' => false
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
    /**
     * Save settings
     *
     * Array keys must be whitelisted (IE must be keys of self::$defaults
     *
     * @param array $settings
     */
    public static function saveSettings($settings)
    {

        //remove any non-allowed indexes before save
        // foreach ($settings as $i => $setting) {
        //     if (!array_key_exists($setting, self::$defaults)) {
        //         unset($settings[$i]);
        //     }
        // }
        update_option(self::$option_key, $settings);
    }
}