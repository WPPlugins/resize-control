=== Resize Control - Compress and resize images after upload ===
Contributors: joeriebeekie, vzrowan
Tags: resize, optimize, image, auto, compression
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 1.1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Auto resize, optimize images; ensure compression for WP accounts to save time, speed, space, and bandwidth.

== Description ==
Try the plugin in <a href="https://tastewp.org/plugins/resize-control" target="_blank">sandbox mode</a>.<br><br>
**Auto resize and compress all your future uploads. Automate all your media resolutions and sizes for you and your wp accounts to save time, site speed, SEO score, disk space and bandwidth. This is a free and easy-to-use plugin that updates frequently. Created by the team behind <a href="https://www.runningwombat.com/tools/image/" target="_blank">Running Wombat</a>.**

== Features ==
- Automatically optimize all future uploads.
- Set maximum image dimensions.
- Choose the resize method: scale, contain or cover.
- Set a background color for resizing.
- Convert images to JPG, PNG or WEBP, or only PNG to JPG.
- Set compression level from 0 to 10 (also for PNG).
- Different settings per post type, for example for products or blog posts.
- Compression and conversion also apply to the image sizes WordPress generates, and to uploads in the block editor.
- Ignore roles for all set resize settings.
- Don't leave unnecessary files on the server.
- No change in the upload process at all.
- Easy setup.

All features of the former Pro version are included for free since version 1.1.0.

**Do you have a question or suggestion**

Contact support <a href="https://tuningwp.com/my-account/support/" target="_blank">https://tuningwp.com/support/</a>

== Installation ==

1. Upload the `resize-control` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. In the dashboard sidebar, click on "Resize control" to go to the "general" screen.
4. Here, you can activate resizing globally and you can choose which WP roles shouldn't be affected by the resize/optimization options (e.g., the admin role).
5. Now go to "Resize options" in the sidebar and click "All media" to set overarching options for all post types. Turn on a post type to give it its own settings.
6. Enter "Image dimensions", choose a resize method and file format, and set the compression level.
7. Click "Save." All future uploads should now be automatically resized and compressed.

https://www.youtube.com/watch?v=p0H2mULMRhE&t=3s

== Frequently Asked Questions ==
= What file types does Resize Control support? =
Resize Control supports all common image file types like JPEG, WEBP and PNG.

= Does it compress the images ? =
Absolutely, this plugin squishes the original images, and you get to pick the quality.

= How do I disable resizing for specific roles? =
In the 'General' screen of the plugin, you can select which roles should not be affected by resizing.

= Does it leave any extra files or EXIF data on the server? =
No, all media are optimized before upload, so there are no extra files or data left.

= Does it resize previously uploaded images =
Images uploaded before installing this plugin won't get resized.

== Screenshots ==

1. General settings panel
2. Settings page for all media like compress, resize etc.
3. Per post type overview

== Changelog ==
= 1.1.0 [November 28, 2026] =
- Add: All features of the former Pro version are now included for free: settings per post type, resize methods (scale, contain, cover), background color and conversion to JPG, PNG or WEBP.
- Add: New "Only PNG to JPG" conversion option. Existing "Convert PNG to JPG" settings are kept.
- Add: Compression and file format now also apply to the image sizes WordPress generates (thumbnail, medium, large and so on) and to uploads that skip the browser step, such as uploads in the block editor and the REST API. Per post type settings are used when the upload belongs to a post.
- Add: Notice that the Resize control premium addon is no longer needed and can be removed.
- Add: Tooltip that explains "Ignore roles".
- Add: Tooltip that explains the resize methods.
- Tweak: Pro badges, "Upgrade to pro" blocks and the license screen are switched off.
- Tweak: Settings are validated when saved (dimensions, compression level, format, method, background color and roles).
- Tweak: The upload script only gets the settings that apply to the current screen and user.
- Tweak: Scripts and styles are versioned, so browsers load the new files after an update.
- Tweak: Updated the translation template with all new texts.
- Fix: The upload script no longer exposes the full user object, including the password hash, in the page source.
- Fix: The "Enable resize" switch now shows the saved state after it was turned off.
- Fix: File extensions in capitals (for example .PNG) are now converted correctly.
- Fix: Removed a request for a script file that did not exist.
- Fix: Duplicate element IDs on the settings page.
- Fix: Tested for WordPress 7.2.

= 1.0.91 [May 13, 2025] =
- Fix: Tested for WordPress 6.8.1

= 1.0.7 - 1.0.9 [October 16, 2024] =
- Add: Integration with TasteWP
- Tweak: Removed coming soon from PRO version.
- Fix: Minor warnings on dashboard
- Tweak: Changed titles for clarity
- Tweak: Resizing is now enabled by default

= 1.0.6 [July 17, 2024] =
- Fix: Tested for WordPress 6.6.
- Fix: Added translation to all tooltips
- Fix: PRO color picker bug

= 1.0.5 [July 5, 2024] =
- Fix: Not loading media library.

= 1.0.4 [June 26, 2024] =
- Add: Background color shadow.
- Fix: Premium posttype sizing.
- Fix: Posttype hitbox size.

= 1.0.3 [June 21, 2024] =
- Added: Premium styles and features.
- Fix: Added all tooltips to translations.
- Fix: Minor styling tweaks.
- Fix: Minor js optimisations.
- Change: plugin title.

= 1.0.2 [Apr 14, 2024] =
- Added: Extra install, features and FAQ documentation.
- Added: Preview plugin support.
- Fix: Background color placeholder change.
- Fix: Minor styling tweaks.

= 1.0.1 [Apr 3, 2024] =
- Added: Translations pot file, to allow community to translate.
- Added: Compatibility for future pro version.
- Fix: Ignore role buttons did not work correctly.
- Fix: Minor styling tweaks.
- Fix: Tested for WordPress 6.5.

= 1.0.0 [Apr 3, 2024] =
- Initial release, no changes.

== Sources ==
* [Browser image compression](https://github.com/Donaldcwl/browser-image-compression) - Includes the uncompressed files for the browser compression library.
