<?php

namespace Reco;

class RecoReplaceScripts
{
    public static $scriptsSupplemented = false;

    public function modifyDefaultScripts($scripts = null)
    {
        if (self::$scriptsSupplemented) {
            return;
        }

        if (wp_script_is('plupload', 'registered')) {
            self::$scriptsSupplemented = true;

            if ($scripts instanceof \WP_Scripts) {
                $scripts->remove('plupload');
            } else {
                wp_deregister_script('plupload');
            }

            $plupload_script = [
                'path' => plugin_dir_url(RECO_PLUGINFILE) . '/admin/js/vendor/plupload.min.js',
                'deps' => [ 'moxiejs' ],
                'ver'  => RECO_VERSION,
            ];

            if ($scripts instanceof \WP_Scripts) {
                $scripts->add('plupload', $plupload_script['path'], $plupload_script['deps'], $plupload_script['ver']);
            } else {
                wp_enqueue_script('plupload', $plupload_script['path'], $plupload_script['deps'], $plupload_script['ver']); // @codingStandardsIgnoreLine
            }

            // Only the options that apply to this screen and user, resolved server side.
            // Named recoconfig (before 1.1.0: recosettings) so the retired premium addon,
            // which still localizes recosettings, cannot override it.
            $config = RecoSettings::clientConfig();
            if ($scripts instanceof \WP_Scripts) {
                $scripts->localize('plupload', 'recoconfig', $config);
            } else {
                wp_localize_script('plupload', 'recoconfig', $config);
            }
        }
    }
}
