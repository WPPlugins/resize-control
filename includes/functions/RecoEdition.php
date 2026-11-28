<?php

namespace Reco;

if (!defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * Switches for the parts of the plugin that belonged to the former Pro split.
 *
 * Since 1.1.0 all former Pro features are part of this plugin and the premium
 * addon is retired. The upsell UI (Pro badges, "Upgrade to pro" blocks) and the
 * license UI are kept in the code for a possible future Pro extension, but are
 * switched off here.
 *
 * These are class constants on purpose, not filters or options: other plugins
 * or users cannot switch them on, only a code change in a release can.
 */
class RecoEdition
{
    /** Pro badges and "Upgrade to pro" calls to action. */
    private const UPSELL_ENABLED = false;

    /**
     * License connection UI and checks. Needs a license implementation
     * (Reco\Premium\RecoLicense), which is not part of this plugin on purpose:
     * it talks to the license server with a secret that must never ship in a
     * public plugin.
     */
    private const LICENSING_ENABLED = false;

    public static function showUpsell(): bool
    {
        return self::UPSELL_ENABLED;
    }

    public static function licensingEnabled(): bool
    {
        return self::LICENSING_ENABLED && class_exists('\Reco\Premium\RecoLicense');
    }

    /** Whether the retired premium addon is still active on this site. */
    public static function legacyAddonActive(): bool
    {
        return defined('RECO_PREMIUM_PLUGINFILE');
    }
}
