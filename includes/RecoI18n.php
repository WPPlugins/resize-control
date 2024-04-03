<?php

/**
 *  Define internationlization for plugin so it's ready
 */

namespace Reco;

class RecoI18n
{
    public function loadDomain()
    {
        load_textdomain('blub-realworks', plugin_dir_path(RECO_PLUGINFILE) . '/languages/reco-nl_NL.mo');
    }
}