<?php
/**
 * Settings form for 'general' (all media) or one post type.
 * Ported from the premium addon in 1.1.0.
 *
 * Expects:
 * - $formSlug   'general' or a post type slug
 * - $formTitle  Heading text
 * - $option     Options from RecoSettings::sanitizeImageOption()
 */
if (!defined('ABSPATH')) exit; // Exit if accessed directly

$formId = 'imageSettings-' . $formSlug;
$width = $option['width'] ?: '700';
$height = $option['height'] ?: '700';
$compression = $option['compression'];
$progress = $compression * 10;
?>
<div class="pt-6 ml-6" id="<?php echo esc_attr($formId) ?>">
    <div class="flex items-start justify-between">
        <div class="flex flex-wrap headingPremium">
            <?php if ($formSlug !== 'general') { ?>
            <div class="inline-block" style="margin-right: 10px;" tooltip="<?php esc_attr_e('Enable different resizing for this posttype', 'resize-control'); ?>">
                <label class="switch">
                    <input name="enablePostTypeOverride" data-posttype="<?php echo esc_attr($formSlug) ?>" type="checkbox" <?php checked($option['enabled']); ?>>
                    <span class="slider round"></span>
                </label>
            </div>
            <?php } ?>
            <h2 class="text-2xl font-semibold font-inter"><?php echo esc_html($formTitle) ?></h2>
            <p class="w-full mt-1 text-sm text-tuning-text font-inter">
                <?php
                if ($formSlug === 'general') {
                    esc_html_e('Select your resize settings for all post types', 'resize-control');
                } else {
                    esc_html_e('Used instead of the settings for all media when the switch is on', 'resize-control');
                }
                ?>
            </p>
        </div>
        <a href="#" class="reco-save mr-6 reco-button"><?php esc_html_e('Save', 'resize-control'); ?></a>
    </div>
    <div class="rounded-md border-[1px] border-tuning-stroke max-w-[600px] mt-6">
        <div class="py-3 px-5 border-b-[1px] border-tuning-stroke">
            <p class="text-base font-medium"><?php esc_html_e('Resize', 'resize-control'); ?></p>
        </div>
        <div class="p-5">
            <label for="width<?php echo esc_attr($formSlug) ?>" class="block text-base font-medium"><?php esc_html_e('Image dimensions', 'resize-control'); ?></label>
            <div class="flex w-full gap-5">
                <div class="w-1/2">
                    <div class="flex mt-2 rounded-md shadow-sm">
                        <div class="relative flex items-stretch flex-grow focus-within:z-10">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <svg width="23" height="9" viewBox="0 0 23 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21.9252 4.66726L18.7432 7.84924M21.9252 4.66726L18.7432 1.48528M21.9252 4.66726L14.5006 4.66726M1.00066 4.66719L4.18264 7.84917M1.00066 4.66719L4.18264 1.48521M1.00066 4.66719H8.42528" stroke="#828F9A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <input type="number" min="1" name="width" value="<?php echo esc_attr($width) ?>" id="width<?php echo esc_attr($formSlug) ?>" class="block w-full pl-12 border-gray-300 rounded-none focus:ring-tuning-blue focus:border-tuning-blue rounded-l-md sm:text-sm" placeholder="700">
                        </div>
                        <button type="button" class="relative inline-flex items-center px-4 py-2 -ml-px space-x-2 text-sm font-medium text-gray-400 border border-gray-300 rounded-r-md bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-tuning-blue focus:border-tuning-blue">
                            <span>Px</span>
                        </button>
                    </div>
                </div>
                <div class="w-1/2">
                    <div class="flex mt-2 rounded-md shadow-sm">
                        <div class="relative flex items-stretch flex-grow focus-within:z-10">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg width="9" height="23" viewBox="0 0 9 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.4623 1.20493L7.64428 4.38692M4.4623 1.20493L1.28032 4.38692M4.4623 1.20493L4.4623 8.62956M4.46223 22.1295L7.64421 18.9475M4.46223 22.1295L1.28025 18.9475M4.46223 22.1295V14.7048" stroke="#828F9A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <input type="number" min="1" name="height" value="<?php echo esc_attr($height) ?>" id="height<?php echo esc_attr($formSlug) ?>" class="block w-full pl-10 border-gray-300 rounded-none focus:ring-tuning-blue focus:border-tuning-blue rounded-l-md sm:text-sm" placeholder="700">
                        </div>
                        <button type="button" class="relative inline-flex items-center px-4 py-2 -ml-px space-x-2 text-sm font-medium text-gray-400 border border-gray-300 rounded-r-md bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-tuning-blue focus:border-tuning-blue">
                            <span>Px</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <p class="mb-2 text-base font-medium"><?php esc_html_e('Resize dimensions', 'resize-control'); ?></p>
                <label class="switch">
                    <input name="resizeDimensions" class="resizeDimensions" type="checkbox" <?php checked($option['enableResizeDimensions']); ?>>
                    <span class="slider round"></span>
                </label>
            </div>

            <div class="mt-5">
                <label for="method<?php echo esc_attr($formSlug) ?>" class="block text-base font-medium">
                    <?php esc_html_e('Resize method', 'resize-control'); ?>
                    <span tooltip="<?php esc_attr_e('Scale: fit within the dimensions. Contain: fit within and fill the rest with the background color. Cover: fill the dimensions and crop the rest.', 'resize-control'); ?>" class="inline-block cursor-help ml-1 w-6 h-6 leading-[1.4rem] text-center align-middle border border-gray-300 border-solid rounded-full">
                        i
                    </span>
                </label>
                <select id="method<?php echo esc_attr($formSlug) ?>" name="method" class="block w-full !max-w-full py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md focus:outline-none focus:ring-tuning-blue sm:text-sm">
                    <option value="scale" <?php selected($option['method'], 'scale'); ?>><?php esc_html_e('Scale', 'resize-control'); ?></option>
                    <option value="contain" <?php selected($option['method'], 'contain'); ?>><?php esc_html_e('Contain', 'resize-control'); ?></option>
                    <option value="cover" <?php selected($option['method'], 'cover'); ?>><?php esc_html_e('Cover', 'resize-control'); ?></option>
                </select>
            </div>

            <div class="relative mt-5">
                <label for="bgcolorView<?php echo esc_attr($formSlug) ?>" class="block text-base font-medium">
                    <?php esc_html_e('Background color', 'resize-control'); ?>
                    <span tooltip="<?php esc_attr_e("Don't apply to non-converted transparent images, such as PNG", 'resize-control'); ?>" class="inline-block cursor-help ml-1 w-6 h-6 leading-[1.4rem] text-center align-middle border border-gray-300 border-solid rounded-full">
                        i
                    </span>
                </label>
                <div class="flex gap-5 mt-1 colorpickcontainer">
                    <input type="text" name="bgcolor" class="bgcolor">
                    <input type="text" value="<?php echo esc_attr($option['background']) ?>" name="bgcolorView" id="bgcolorView<?php echo esc_attr($formSlug) ?>" class="block w-full py-2 pl-3 border-gray-300 rounded-md shadow-sm bgcolorView focus:ring-tuning-blue focus:border-tuning-blue sm:text-sm" placeholder="#FFFFFF">
                    <div style="background-color: <?php echo esc_attr($option['background'] ?: '#FFFFFF') ?>;" class="flex-shrink-0 w-10 h-10 border border-gray-300 rounded blokkie"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="rounded-md border-[1px] border-tuning-stroke max-w-[600px] mt-6">
        <div class="py-3 px-5 border-b-[1px] border-tuning-stroke">
            <p class="text-base font-medium"><?php esc_html_e('Convert/compress', 'resize-control'); ?></p>
        </div>
        <div class="p-5 -mt-5">
            <div class="mt-5">
                <label for="convert<?php echo esc_attr($formSlug) ?>" class="block text-base font-medium"><?php esc_html_e('Convert to file format', 'resize-control'); ?></label>
                <select id="convert<?php echo esc_attr($formSlug) ?>" name="convert" class="block w-full !max-w-full py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md focus:outline-none focus:ring-tuning-blue sm:text-sm">
                    <option value="none" <?php selected($option['convert'], 'none'); ?>><?php esc_html_e('No conversion', 'resize-control'); ?></option>
                    <option value="pngtojpg" <?php selected($option['convert'], 'pngtojpg'); ?>><?php esc_html_e('Only PNG to JPG', 'resize-control'); ?></option>
                    <option value="jpeg" <?php selected($option['convert'], 'jpeg'); ?>><?php esc_html_e('All to JPG', 'resize-control'); ?></option>
                    <option value="png" <?php selected($option['convert'], 'png'); ?>><?php esc_html_e('All to PNG', 'resize-control'); ?></option>
                    <option value="webp" <?php selected($option['convert'], 'webp'); ?>><?php esc_html_e('All to WEBP', 'resize-control'); ?></option>
                    <?php // AVIF was prepared but disabled in the premium addon: <option value="avif">AVIF</option> ?>
                </select>
            </div>
            <div class="pb-5 mt-5">
                <p class="mb-2 text-base font-medium"><?php esc_html_e('Compression level', 'resize-control'); ?>
                    <span tooltip="<?php esc_attr_e('The higher the number, the smaller the file', 'resize-control'); ?>" class="inline-block cursor-help ml-1 w-6 h-6 leading-[1.4rem] text-center align-middle border border-gray-300 border-solid rounded-full">
                        i
                    </span>
                </p>
                <div class="range">
                    <input style="<?php echo esc_attr("background: linear-gradient(to right, #4272F9 {$progress}%, #ccc {$progress}%)") ?>" type="range" min="0" max="10" value="<?php echo esc_attr($compression) ?>" class="range-input" />
                    <div class="inline float-left text-sm font-medium text-gray-500 value2"><?php echo esc_html($compression) ?></div>
                    <div class="inline float-right text-sm font-medium text-gray-500">10</div>
                </div>
            </div>
        </div>
    </div>
    <a href="#" class="reco-save my-6 mr-6 reco-button"><?php esc_html_e('Save', 'resize-control'); ?></a>
</div>
