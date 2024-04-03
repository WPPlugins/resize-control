<?php

namespace Reco;

$settings = RecoSettings::getSettings(true);

?>
<main class="h-full mt-6 mr-6 bg-white rounded-md shadow-md">
    <header class="p-4 border-b-[1px] border-tuning-stroke">
        <img class="inline-block" src="<?php echo esc_attr(plugins_url('assets/logo.svg', dirname(__FILE__))) ?>" />
        <div class="inline-block ml-2 align-middle">
            <h1 class="p-0 m-0 text-lg font-semibold font-inter">Resize Control</h1>
            <p class="text-sm text-tuning-text font-inter">Control all future uploads</p>
        </div>
        <div class="inline-block float-right ml-2 align-right">
            <h4 class="p-0 m-0 text-base font-medium text-right font-inter">Mr. Unknown</h4>
            <p class="text-sm text-right text-tuning-text font-inter">Free plan</p>
        </div>
    </header>
    <div class="flex">
        <aside class="w-1/6 pt-6">
            <button id="openDefault" class="py-2 tablinks" onclick="openTab(event, 'general')">
                <img class="inline pl-10 pr-1" src="<?php echo esc_attr(plugins_url('assets/settings.svg', dirname(__FILE__))) ?>" />
                <p class="inline text-base font-medium align-middle font-inter">General</p>
            </button>
            <button id="perPostType" class="py-2 tablinks" onclick="openTab(event, 'perposttype')">
                <img class="inline pl-10 pr-1" src="<?php echo esc_attr(plugins_url('assets/grid.svg', dirname(__FILE__))) ?>" />
                <p class="inline text-base font-medium align-middle text-tuning-text font-inter">Per post type</p>
                <!-- <img class="inline pl-10 pr-1" src="<?php echo esc_attr(plugins_url('assets/chevron.svg', dirname(__FILE__))) ?>" /> -->
                <!-- <div class="pt-2 pl-16">
                    <ul>
                        <li class="pt-2 text-base font-medium font-inter text-tuning-text">Overview</li>
                        <li class="pt-2 text-base font-medium font-inter text-tuning-text">General</li>
                        <li class="pt-2 text-base font-medium font-inter text-tuning-text">Products</li>
                    </ul>
                </div> -->
            </button>
        </aside>
        <section class="w-5/6  border-l-[1px] border-tuning-stroke">
            <div id="general" class="pt-6 ml-6 tabcontent">
                <div class="flex items-start justify-between">
                    <div>
                    <h2 class="text-2xl font-semibold font-inter">General</h2>
                    <p class="text-sm text-tuning-text font-inter">Set your global preferences</p>
                    </div>
                    <a id="saveSettings" href="#" class="mr-6 reco-button">Save</a>
                </div>
                <div class="rounded-md border-[1px] border-tuning-stroke max-w-[600px] mt-6">
                    <div class="py-3 px-5 border-b-[1px] border-tuning-stroke">
                        <p class="text-base font-medium">Settings</p>
                    </div>
                    <div class="p-5">
                        <div class="mb-8">
                            <p class="mb-2 text-base font-medium">Ignore roles</p>

                            <?php
                            //Get all available roles
                            $roles = get_editable_roles();
                            ob_start();
                            foreach ($roles as $key => $role) {
                                $name = $role['name'];
                                $slug = $key;

                                //$settings['ignoredroles'] is a comma seperated string of ignored roles we need to convert to an array
                                $ignoredroles = explode(',', $settings['ignoredroles']);

                                //if $settings['ignoredroles'] contains $slug, add checked to the checkbox
                                if (in_array($slug, $ignoredroles)) {
                                    $checked = 'checked';
                                } else {
                                    $checked = '';
                                }
                                ?>
                                <label class="check-button-small role-to-ignore">
                                    <input data-name="<?php echo esc_attr($slug) ?>" type="checkbox" <?php echo esc_attr($checked)?>>
                                    <span class="my-[3px]">
                                        <?php echo esc_html($name) ?>
                                    </span>
                                </label>
                                <?php
                            }
                            echo wp_kses_post(ob_get_clean());
                            ?>
                        </div>
                        <div>
                            <?php
                            //enable resize
                            if ($settings['enableresize'] == 1) {
                                $checked = 'checked';
                            } else {
                                $checked = '';
                            }
                            ?>
                            <style>
                                input:checked + .slider:before {
                                    background-image: url("<?php echo esc_attr(plugins_url('assets/check.svg', dirname(__FILE__))) ?>");
                                }
                            </style>
                            <p class="mb-2 text-base font-medium">Enable resize</p>
                            <label class="switch enableresize">
                                <input type="checkbox" <?php echo esc_attr($checked) ?>>
                                <span class="slider round"></span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="mb-6 mt-12 max-w-[600px] flex">
                    <div class="w-1/2">
                    <h3 class="text-2xl font-semibold font-inter">Upgrade to pro</h3>
                    <p><em>Coming soon</em></p>
                    <ul class="mt-5">
                        <li class="flex py-2 text-sm text-tuning-text font-inter"><svg class="flex-shrink-0 mr-3" width="20" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="11" fill="#4272F9"/><path d="M7.25 11.375L10.25 14.375L14.75 7.625" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Convert any image automaticly to JPG or WEBP</li>
                        <li class="flex py-2 text-sm text-tuning-text font-inter"><svg class="flex-shrink-0 mr-3" width="20" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="11" fill="#4272F9"/><path d="M7.25 11.375L10.25 14.375L14.75 7.625" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Cover, contain, fill and scale down resize method</li>
                        <li class="flex py-2 text-sm text-tuning-text font-inter"><svg class="flex-shrink-0 mr-3" width="20" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="11" fill="#4272F9"/><path d="M7.25 11.375L10.25 14.375L14.75 7.625" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Set default background colors for resizing</li>
                        <li class="flex py-2 text-sm text-tuning-text font-inter"><svg class="flex-shrink-0 mr-3" width="20" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="11" fill="#4272F9"/><path d="M7.25 11.375L10.25 14.375L14.75 7.625" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Resize contol per post type</li>
                    </ul>
                    <a href="https://tuningwp.com/resize-control/#get" target="_blank" class="mt-5 reco-button">Upgrade</a>
                </div>
                <div class="w-2/3">
                <object class="float-right" width="280" height="266" type="image/svg+xml" data="<?php echo esc_attr(plugins_url('assets/wizard.svg', dirname(__FILE__))) ?>">
                    <img src="<?php echo esc_attr(plugins_url('assets/wizard.svg', dirname(__FILE__))) ?>" />
                </object>
                </div>
            </div>
        </div>
        <div id="perposttype" class="pt-6 ml-6 tabcontent">
                <div class="flex items-start justify-between">
                    <div>
                    <h2 class="text-2xl font-semibold font-inter">Per post type</h2>
                    <p class="text-sm text-tuning-text font-inter">Select your resize settings per post type</p>
                    </div>
                </div>
                <div class="flex">

                    <?php
                    
                    $general = $settings['imageoptions'][0]['general'];
                    $width = $general['width'] ? $general['width'] : '700';
                    $height = $general['height'] ? $general['height'] : '700';
                    ?>

                    <a onclick="openTab(event, 'perposttypeform', 'perPostType')" href="#" class="inline-flex p-6 mt-6 mr-6 rounded-md shadow tablinks">
                        <div class="rounded bg-tuning-gray p-[14px]">
                            <img class="inline" src="<?php echo esc_attr(plugins_url('assets/gridactive.svg', dirname(__FILE__))) ?>" />
                        </div>
                        <div class="pl-[14px]">
                            <p class="inline text-base font-medium text-black font-inter">Default</p>
                            <p class="text-sm text-tuning-text font-inter"><?php
                                if ($general['enableResizeDimensions'] == 0) {
                                    echo "<p style='color:#00000036;' class='text-sm line-through opacity-50 font-inter'><span class='text-tuning-text'>" . esc_html($width) . " x " . esc_html($height) . "</span></p>";
                                } else {
                                    echo "<p class='text-sm text-tuning-text font-inter'>" . esc_html($width) . " x " . esc_html($height) . "</p>";
                                }
                            ?></p>
                        </div>
                    </a>
                    <div class="relative">
                        <a href="https://tuningwp.com/resize-control/#get" target="_blank" class="absolute px-3 py-1 text-base font-medium text-black bg-white rounded-full shadow top-1.5 proLock -right-4 font-inter">
                            Pro
                            <img class="inline" src="<?php echo esc_attr(plugins_url('assets/lock.svg', dirname(__FILE__))) ?>" />
                        </a>
                        <div class="inline-flex p-6 mt-6 rounded-md shadow opacity-50 cursor-not-allowed">

                            <div class="rounded bg-tuning-gray p-[14px]">
                                <div class="dashicons-before dashicons-admin-post perPostIcon"><br></div>
                            </div>
                            <div class="pl-[14px]">
                                <p class="inline text-base font-medium text-black font-inter">Posts</p>
                                <p class="text-sm text-tuning-text font-inter">500 x 500</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-6 mt-12 max-w-[600px] flex">
                    <div class="w-1/2">
                    <h3 class="text-2xl font-semibold font-inter">Upgrade to pro</h3>
                    <p><em>Coming soon</em></p>
                    <ul class="mt-5">
                        <li class="flex py-2 text-sm text-tuning-text font-inter"><svg class="flex-shrink-0 mr-3" width="20" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="11" fill="#4272F9"/><path d="M7.25 11.375L10.25 14.375L14.75 7.625" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Convert any image automaticly to JPG or WEBP</li>
                        <li class="flex py-2 text-sm text-tuning-text font-inter"><svg class="flex-shrink-0 mr-3" width="20" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="11" fill="#4272F9"/><path d="M7.25 11.375L10.25 14.375L14.75 7.625" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Cover, contain, fill and scale down resize method</li>
                        <li class="flex py-2 text-sm text-tuning-text font-inter"><svg class="flex-shrink-0 mr-3" width="20" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="11" fill="#4272F9"/><path d="M7.25 11.375L10.25 14.375L14.75 7.625" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Set default background colors for resizing</li>
                        <li class="flex py-2 text-sm text-tuning-text font-inter"><svg class="flex-shrink-0 mr-3" width="20" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="11" fill="#4272F9"/><path d="M7.25 11.375L10.25 14.375L14.75 7.625" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Resize contol per post type</li>
                    </ul>
                    <a href="https://tuningwp.com/resize-control/#get" target="_blank" class="mt-5 reco-button">Upgrade</a>
                </div>
                <div class="w-2/3">
                    <object class="float-right" width="280" height="266" type="image/svg+xml" data="<?php echo esc_attr(plugins_url('assets/wizard.svg', dirname(__FILE__))) ?>">
                        <img src="<?php echo esc_attr(plugins_url('assets/wizard.svg', dirname(__FILE__))) ?>" />
                    </object>
                </div>
            </div>
        </div>

        <div class="tabcontent" id="perposttypeform">
            <?php
                include_once('forms/PerPostType.php');
            ?>
        </div>

    </section>
</main>