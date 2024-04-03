<?php

namespace Reco;

class EnqueueAdmin
{
    public function loadJS($hook)
    {
        //Wordpress media library page
        wp_enqueue_script('PngScript', plugin_dir_url(RECO_PLUGINFILE) . '/admin/js/browser-image-compression.js');

        if ('toplevel_page_tuning-wp' != $hook) {
            return;
        }

        wp_enqueue_script('RecoImage', plugin_dir_url(RECO_PLUGINFILE) . '/admin/js/reco-image.js', array('jquery', 'plupload', 'wp-plupload'), null, true);
        wp_enqueue_script('RecoScript', plugin_dir_url(RECO_PLUGINFILE) . '/admin/js/reco-script.js');
        wp_localize_script('RecoScript', 'ajax_var', array(
        'adminurl' => get_admin_url(),
        'ajaxurl' => admin_url('admin-ajax.php'),
        'resturl' => rest_url('reco-api/v1/settings'),
        'nonce' => wp_create_nonce('wp_rest'),
        ));
    }

    public function loadCSS($hook)
    {
        //TODO: Nog even kijken want nu checken we alleen op hoofdpagina dus werkt wss niet
        if ('toplevel_page_tuning-wp' != $hook) {
            return;
        }
        wp_enqueue_style( 'wpb-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap', false ); 
        wp_enqueue_style('RecoStyle', plugin_dir_url(RECO_PLUGINFILE) . '/admin/css/reco-style.min.css');
    }
}