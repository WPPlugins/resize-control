<?php

namespace Reco;

if (!defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * Applies the plugin's settings to WordPress' own image processing.
 *
 * The browser step in the plupload replacement only touches the uploaded original.
 * These filters make the sub-sizes follow the same compression and format, and
 * cover uploads that bypass that step (block editor, REST API, WP-CLI). WordPress
 * passes both filters to its client-side media pipeline too (7.1+, Media Library
 * and media modal since 7.2).
 */
class RecoImageFilters
{
    /** Formats where an encode quality means lossy compression. */
    private const LOSSY_TYPES = ['image/jpeg', 'image/webp', 'image/avif'];

    /** Formats the browser step can convert between. */
    private const CONVERTIBLE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/avif'];

    /**
     * Lowers the encode quality to the plugin's compression level.
     *
     * Level 0 leaves WordPress' quality untouched. Other levels map the same way
     * as the browser step (level n => quality (10 - n) * 10), but never raise the
     * quality above WordPress' value, so sub-sizes never get larger than without
     * the plugin.
     *
     * @param int    $quality  Quality WordPress would use.
     * @param string $mimeType Output mime type.
     * @return int
     */
    public function filterQuality($quality, $mimeType = '')
    {
        $options = RecoSettings::activeImageOptions($this->uploadPostType());
        if (!$options || !in_array($mimeType, self::LOSSY_TYPES, true)) {
            return $quality;
        }

        $level = $options['compression'];
        if ($level <= 0) {
            return $quality;
        }

        $mapped = max(1, (10 - min($level, 10)) * 10);
        return min((int) $quality, $mapped);
    }

    /**
     * Maps input mime types to the output format chosen in the settings.
     *
     * @param array $formats Map of input mime type => output mime type.
     * @return array
     */
    public function filterOutputFormat($formats)
    {
        $options = RecoSettings::activeImageOptions($this->uploadPostType());
        if (!$options || !is_array($formats)) {
            return $formats;
        }

        $convert = $options['convert'];

        if ($convert === 'pngtojpg') {
            $formats['image/png'] = 'image/jpeg';
            return $formats;
        }

        if ($convert !== 'none') {
            $target = 'image/' . $convert;
            foreach (self::CONVERTIBLE_TYPES as $type) {
                if ($type !== $target) {
                    $formats[$type] = $target;
                }
            }
        }

        return $formats;
    }

    /**
     * Post type of the post the current upload is attached to, if known.
     *
     * Classic uploads send it as post_id, uploads through the REST API (and the
     * client-side pipeline in WordPress 7.2) as post. Sub-size sideloads and the
     * finalize step only know the attachment, so its parent is used.
     */
    private function uploadPostType(): ?string
    {
        $parentId = 0;
        foreach (['post_id', 'post'] as $key) {
            if (isset($_REQUEST[$key]) && is_numeric($_REQUEST[$key])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read only, to pick settings
                $parentId = (int) $_REQUEST[$key]; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                break;
            }
        }

        if (!$parentId) {
            $route = $GLOBALS['wp']->query_vars['rest_route'] ?? '';
            if (is_string($route) && preg_match('#^/wp/v2/media/(\d+)#', $route, $matches)) {
                $parentId = (int) wp_get_post_parent_id((int) $matches[1]);
            }
        }

        if ($parentId <= 0) {
            return null;
        }

        $postType = get_post_type($parentId);
        return $postType ?: null;
    }
}
