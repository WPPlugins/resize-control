<?php

namespace Reco;

class EnqueueAdmin
{
    public function loadJS($hook)
    {
        //Wordpress media library page
        wp_enqueue_script('PngScript', plugin_dir_url(RECO_PLUGINFILE) . '/admin/js/browser-image-compression.js', [], RECO_VERSION);

        if ('toplevel_page_tuning-wp' != $hook) {
            return;
        }

        // Since 1.1.0 the settings page always uses this plugin's own script (per post type
        // settings included), also when the retired premium addon is still active.
        wp_enqueue_script('wp-color-picker');
        // reco-image.js does not exist (404 before 1.1.0); kept commented for reference.
        // wp_enqueue_script('RecoImage', plugin_dir_url(RECO_PLUGINFILE) . '/admin/js/reco-image.js', array('jquery', 'plupload', 'wp-plupload'), null, true);
        wp_enqueue_script('RecoScript', plugin_dir_url(RECO_PLUGINFILE) . '/admin/js/reco-script.js', ['wp-color-picker', 'jquery'], RECO_VERSION, true);
        wp_localize_script('RecoScript', 'ajax_var', array(
        'adminurl' => get_admin_url(),
        'ajaxurl' => admin_url('admin-ajax.php'),
        'resturl' => rest_url('reco-api/v1/settings'),
        'restlicenseurl' => rest_url('reco-api/v1/license'),
        'nonce' => wp_create_nonce('wp_rest'),
        'posttypes' => array_keys(RecoSettings::postTypes()),
        ));
    }

    public function loadCSS($hook)
    {
        if ('toplevel_page_tuning-wp' != $hook) {
            return;
        }
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_style( 'wpb-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap', false );
        wp_enqueue_style('RecoStyle', plugin_dir_url(RECO_PLUGINFILE) . '/admin/css/reco-style.min.css', [], RECO_VERSION);
    }

    /**
     * Tells admins that the retired premium addon is no longer needed.
     */
    public function legacyAddonNotice()
    {
        if (!RecoEdition::legacyAddonActive() || !current_user_can('activate_plugins')) {
            return;
        }

        printf(
            '<div class="notice notice-info"><p>%s</p></div>',
            esc_html__('Resize Control now includes all former Pro features. The "Resize control premium addon" is no longer used and can be deactivated and removed.', 'resize-control')
        );
    }
}
