# [Page Index](https://development.azurecurve.co.uk/classicpress-plugins/page-index/)
![Plugin Banner](/assets/images/banner-1544x500.png)

Shortcode which displays a simple tile based page index showing the child pages.

## Description

Shortcode which displays a simple tile based page index showing the child pages of the loaded page or of the supplied pageid or slug. This plugin is multisite compatible.

To use simply place the [page-index] shortcode on a page or in a post. Tiled page index based on child pages of the page the shortcode is used on.

If a different page index is required, or the shortcode is used in a post use one of the following parameters:
* `pageid`
* `slug`

e.g. `[page-index pageid='32']` or `[page-index slug='mythology/celtic-fairy-tales']`

If both parameters are supplied, then pageid will take precedence and slug will be ignored.

Integrated with [Flags](https://development.azurecurve.co.uk/classicpress-plugins/flags/) plugin to display flag in page index; add custom `Flag` custom field to page.

Integrated with [Icons](https://development.azurecurve.co.uk/classicpress-plugins/icons/) plugin to display icon in page index; add custom `Icon` custom field to page.

This plugin is multisite compatible; each site will need settings to be configured in the admin dashboard.

## Installation

* Download the latest release of the plugin from [GitHub](https://github.com/azurecurve/azrcrv-page-index/releases/latest/).
* Upload the entire zip file using the Plugins upload function in your ClassicPress admin panel.
* Activate the plugin.
* Configure relevant settings via the configuration page in the admin control panel (azurecurve menu).

## Frequently Asked Questions

### Can I translate this plugin?
Yes, the .pot file is in the plugin's assets/languages folder; if you do translate this plugin, please send the .po and .mo files to translations@azurecurve.co.uk for inclusion in the next version (full credit will be given).

### Is this plugin compatible with both WordPress and ClassicPress?
This plugin is developed for ClassicPress, but will likely work on WordPress.

## Changelog

### [Version 2.0.1](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v2.0.1)

* Update UpdateClient.class.php to 2.6.0.

### [Version 2.0.0](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v2.0.0)

* Rebuilt to match the current azurecurve plugin architecture (namespaced code, settings/menu split across includes files, tabbed azrcrv-ui-tabs admin UI matching Shortcodes in Comments/Shortcodes in Widgets).
* Removed the jQuery/jQuery UI dependency from the settings screen; tabs are now plain CSS/vanilla JS. This also removes four broken enqueues of jquery-ui.css/jquery-ui.structure.css/jquery-ui.js/jquery.js files that did not actually exist in the plugin and were 404ing on every visit to the settings screen.
* Fixed a bug where the Timelines-integration "has a timeline entry" check used malformed SQL (a %s placeholder wrapped in its own literal quotes, on top of $wpdb->prepare()'s own quoting), so the check never actually matched and the timeline signifier never appeared.
* Fixed a fatal error (PHP 8+) when the shortcode's `slug` attribute didn't match any page - now falls back to the current page instead of reading ->ID off a null result.
* Fixed the Icons-integration call passing an unkeyed array (`azrcrv_i_icon( array( $icon ) )`) instead of the documented, keyed form (`azrcrv_i_icon( array( 'id' => $icon ) )`), matching the Flags-integration call's convention.
* Fixed unescaped output (page URL, slug and title) in the generated index links.
* Fixed a PHP notice on admin.php requests without a 'page' query var (missing isset() check).
* Fixed an inefficient `plugin_action_links` hook so it no longer runs for every plugin on the Plugins list page.
* Fixed a PHP warning on a never-configured settings page (defaults weren't actually applied on read).
* Replaced the hard-coded Flags/Icons/Timelines links with a standard, auto-generated Other Plugins tab.
* Replaced the plugin's shared azurecurve cross-plugin menu population logic (previously re-run unconditionally on every admin_init, always writing to the database) with the activation/upgrade-hook based logic shared with the rest of the azurecurve plugin family, which only writes when something actually changed.
* Text domain changed from `page-index` to `azrcrv-pi`, and the languages folder moved from `/languages` to `/assets/languages`, matching every other azurecurve plugin. Existing translations will need to be rebuilt against the new domain/path.
* Requires PHP raised from 7.4 to 8.2, matching the rest of the azurecurve plugin family.
* All settings, the `[page-index]`/`[PAGE-INDEX]` shortcode and its attributes, and the `azrcrv-pi-color`/`azrcrv-pi-background`/`Flag`/`Icon` custom field names are unchanged, so existing content keeps working with no migration step. 
* **Security fix:** the color/background/width/height/line-height/margin/padding/text-align/font-weight values (from the Defaults tab settings, from the shortcode's own attributes, and from the per-page azrcrv-pi-color/azrcrv-pi-background custom fields) were only escaped for safe HTML-attribute placement, not validated as CSS - a value such as background="#007fff; border: 3px solid red" passed straight through and injected an extra CSS declaration. Every value is now validated against the specific shape that CSS property can legitimately take (see includes/functions-css-sanitize.php); anything that doesn't match is discarded outright, on save AND again defensively at output, so a value already stored before this fix self-heals without needing to be re-saved.
* Added a new **Border** default (and matching `border` shortcode attribute), e.g. `3px solid red` - validated as exactly `width style color`, each part checked independently.
* Added an Instructions tab to the settings screen - covers basic use, styling/shortcode attributes, per-page color overrides, and Flags/Icons/Timelines integration.
* Update readme.md and remove readme.txt (not required for ClassicPress).
* Update azurecurve menu.

### [Version 1.6.5](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.6.5)

* Update plugin header for compatibility with ClasssicPress v2.

### [Version 1.6.4](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.6.4)

* Update plugin header and readme for compatibility with ClassicPress Directory v2.
* Update Update Manager to version 2.5.0.

### [Version 1.6.3](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.6.3)

* Update readme file for compatibility with ClassicPress Directory.

### [Version 1.6.2](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.6.2)

* Update readme files.
* Update language template.
* Fix bug with azurecurve menu.

### [Version 1.6.1](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.6.1)

* Update azurecurve menu.
* Update readme files.

### [Version 1.6.0](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.6.0)

* Refactor settings page to be accessible using tabs with aria.
* Update translations to escape strings.
* Update azurecurve menu and logo.

### [Version 1.5.3](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.5.3)

* Fix bug with available icons not listing when [Icons](https://development.azurecurve.co.uk/classicpress-plugins/icons/) integration enabled.

### [Version 1.5.2](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.5.2)

* Fix bug with timeline integration.

### [Version 1.5.1](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.5.1)

* Fix bug with timeline signifier not working correctly when integrated with Icons, but no icon selected.

### [Version 1.5.0](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.5.0)

* Integrate with [Flags](https://development.azurecurve.co.uk/classicpress-plugins/flags/)
* Integrate with [Icons](https://development.azurecurve.co.uk/classicpress-plugins/icons/) for icon in page index and timeline signifier.
* Add tabs to settings page.
* Fix bug with plugin active check.
* Update azurecurve plugin menu.

### [Version 1.4.0](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.4.0)

* Fix plugin action link to use admin_url() function.
* Rewrite option handling so defaults not stored in database on plugin initialisation.
* Update azurecurve plugin menu.
* Amend to only load css when shortcode on page.

### [Version 1.3.1](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.3.1)

* Fix bug with incorrect plugin slug declaration for plugin icon and banner.

### [Version 1.3.0](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.3.0)

* Add integration with [Timelines](https://development.azurecurve.co.uk/classicpress-plugins/timelines/) from [azurecurve](https://development.azurecurve.co.uk/classicpress-plugins/).
* Add plugin icon and banner.
* Update generation of page URL to use get_permalink.
* Update CSS to use flexbox instead of line height to handle wrapping within page index tiles.

### [Version 1.2.5](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.2.5)

* Fix bug with pageid parameter not working.

### [Version 1.2.4](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.2.4)

* Fix bug with setting of default options.
* Fix bug with plugin menu.
* Update plugin menu css.

### [Version 1.2.3](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.2.3)

* Rewrite default option creation function to resolve several bugs.
* Upgrade azurecurve plugin to store available plugins in options.

### [Version 1.2.2](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.2.2)

* Update Update Manager class to v2.0.0.
* Update action link.
* Update azurecurve menu icon with compressed image.

### [Version 1.2.1](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.2.1)

* Fix bug with incorrect language load text domain.

### [Version 1.2.0](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.2.0)

* Add integration with Update Manager for automatic updates.
* Fix issue with display of azurecurve menu.
* Change settings page heading.
* Add load_plugin_textdomain to handle translations.

### [Version 1.1.0](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.1.0)

* Add protocol check when constructing page index.

### [Version 1.0.1](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.0.1)

* Update azurecurve menu for easier maintenance.
* Move require of azurecurve menu below security check.

### [Version 1.0.0](https://github.com/azurecurve/azrcrv-page-index/releases/tag/v1.0.0)

* Initial release for ClassicPress forked from azurecurve Page Index WordPress Plugin.

## Other Notes

### About azurecurve

**azurecurve** was one of the first plugin developers to start developing for ClassicPress; all plugins are available from [azurecurve Development](https://development.azurecurve.co.uk/) and are integrated with the [Update Manager plugin](https://directory.classicpress.net/plugins/update-manager) for fully integrated, no hassle, updates.

The plugins available from **azurecurve** are:

* Add Open Graph Tags - [details](https://development.azurecurve.co.uk/classicpress-plugins/add-open-graph-tags/) / [download](https://github.com/azurecurve/azrcrv-add-open-graph-tags/releases/latest/)
* Add Twitter Cards - [details](https://development.azurecurve.co.uk/classicpress-plugins/add-twitter-cards/) / [download](https://github.com/azurecurve/azrcrv-add-twitter-cards/releases/latest/)
* Avatars - [details](https://development.azurecurve.co.uk/classicpress-plugins/avatars/) / [download](https://github.com/azurecurve/azrcrv-avatars/releases/latest/)
* BBCode - [details](https://development.azurecurve.co.uk/classicpress-plugins/bbcode/) / [download](https://github.com/azurecurve/azrcrv-bbcode/releases/latest/)
* Breadcrumbs - [details](https://development.azurecurve.co.uk/classicpress-plugins/breadcrumbs/) / [download](https://github.com/azurecurve/azrcrv-breadcrumbs/releases/latest/)
* Broken Links - [details](https://development.azurecurve.co.uk/classicpress-plugins/broken-links/) / [download](https://github.com/azurecurve/azrcrv-broken-links/releases/latest/)
* Call-out Boxes - [details](https://development.azurecurve.co.uk/classicpress-plugins/call-out-boxes/) / [download](https://github.com/azurecurve/azrcrv-call-out-boxes/releases/latest/)
* Chroma - [details](https://development.azurecurve.co.uk/classicpress-plugins/chroma/) / [download](https://github.com/azurecurve/azrcrv-chroma/releases/latest/)
* Code - [details](https://development.azurecurve.co.uk/classicpress-plugins/code/) / [download](https://github.com/azurecurve/azrcrv-code/releases/latest/)
* Comment Validator - [details](https://development.azurecurve.co.uk/classicpress-plugins/comment-validator/) / [download](https://github.com/azurecurve/azrcrv-comment-validator/releases/latest/)
* Conditional Links - [details](https://development.azurecurve.co.uk/classicpress-plugins/conditional-links/) / [download](https://github.com/azurecurve/azrcrv-conditional-links/releases/latest/)
* Contact Forms - [details](https://development.azurecurve.co.uk/classicpress-plugins/contact-forms/) / [download](https://github.com/azurecurve/azrcrv-contact-forms/releases/latest/)
* Disable FLoC - [details](https://development.azurecurve.co.uk/classicpress-plugins/disable-floc/) / [download](https://github.com/azurecurve/azrcrv-disable-floc/releases/latest/)
* Display After Post Content - [details](https://development.azurecurve.co.uk/classicpress-plugins/display-after-post-content/) / [download](https://github.com/azurecurve/azrcrv-display-after-post-content/releases/latest/)
* Estimated Read Time - [details](https://development.azurecurve.co.uk/classicpress-plugins/estimated-read-time/) / [download](https://github.com/azurecurve/azrcrv-estimated-read-time/releases/latest/)
* Events - [details](https://development.azurecurve.co.uk/classicpress-plugins/events/) / [download](https://github.com/azurecurve/azrcrv-events/releases/latest/)
* Feed to Post - [details](https://development.azurecurve.co.uk/classicpress-plugins/feed-to-post/) / [download](https://github.com/azurecurve/azrcrv-feed-to-post/releases/latest/)
* Filtered Categories - [details](https://development.azurecurve.co.uk/classicpress-plugins/filtered-categories/) / [download](https://github.com/azurecurve/azrcrv-filtered-categories/releases/latest/)
* Flags - [details](https://development.azurecurve.co.uk/classicpress-plugins/flags/) / [download](https://github.com/azurecurve/azrcrv-flags/releases/latest/)
* Floating Featured Image - [details](https://development.azurecurve.co.uk/classicpress-plugins/floating-featured-image/) / [download](https://github.com/azurecurve/azrcrv-floating-featured-image/releases/latest/)
* Get GitHub File - [details](https://development.azurecurve.co.uk/classicpress-plugins/get-github-file/) / [download](https://github.com/azurecurve/azrcrv-get-github-file/releases/latest/)
* Icons - [details](https://development.azurecurve.co.uk/classicpress-plugins/icons/) / [download](https://github.com/azurecurve/azrcrv-icons/releases/latest/)
* Image Optimiser - [details](https://development.azurecurve.co.uk/classicpress-plugins/image-optimiser/) / [download](https://github.com/azurecurve/azrcrv-image-optimiser/releases/latest/)
* Images - [details](https://development.azurecurve.co.uk/classicpress-plugins/images/) / [download](https://github.com/azurecurve/azrcrv-images/releases/latest/)
* Insult Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/insult-generator/) / [download](https://github.com/azurecurve/azrcrv-insult-generator/releases/latest/)
* Load Admin CSS - [details](https://development.azurecurve.co.uk/classicpress-plugins/load-admin-css/) / [download](https://github.com/azurecurve/azrcrv-load-admin-css/releases/latest/)
* Loop Injection - [details](https://development.azurecurve.co.uk/classicpress-plugins/loop-injection/) / [download](https://github.com/azurecurve/azrcrv-loop-injection/releases/latest/)
* Lorem Ipsum Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/lorem-ipsum-generator/) / [download](https://github.com/azurecurve/azrcrv-lorem-ipsum-generator/releases/latest/)
* Maintenance Mode - [details](https://development.azurecurve.co.uk/classicpress-plugins/maintenance-mode/) / [download](https://github.com/azurecurve/azrcrv-maintenance-mode/releases/latest/)
* Markdown - [details](https://development.azurecurve.co.uk/classicpress-plugins/markdown/) / [download](https://github.com/azurecurve/azrcrv-markdown/releases/latest/)
* Nearby - [details](https://development.azurecurve.co.uk/classicpress-plugins/nearby/) / [download](https://github.com/azurecurve/azrcrv-nearby/releases/latest/)
* Page Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/page-index/) / [download](https://github.com/azurecurve/azrcrv-page-index/releases/latest/)
* Post Archive - [details](https://development.azurecurve.co.uk/classicpress-plugins/post-archive/) / [download](https://github.com/azurecurve/azrcrv-post-archive/releases/latest/)
* Quiz Engine - [details](https://development.azurecurve.co.uk/classicpress-plugins/quiz-engine/) / [download](https://github.com/azurecurve/azrcrv-quiz-engine/releases/latest/)
* Read GitHub File - [details](https://development.azurecurve.co.uk/classicpress-plugins/read-github-file/) / [download](https://github.com/azurecurve/azrcrv-read-github-file/releases/latest/)
* Redirect - [details](https://development.azurecurve.co.uk/classicpress-plugins/redirect/) / [download](https://github.com/azurecurve/azrcrv-redirect/releases/latest/)
* Remove Revisions - [details](https://development.azurecurve.co.uk/classicpress-plugins/remove-revisions/) / [download](https://github.com/azurecurve/azrcrv-remove-revisions/releases/latest/)
* RSS Feed - [details](https://development.azurecurve.co.uk/classicpress-plugins/rss-feed/) / [download](https://github.com/azurecurve/azrcrv-rss-feed/releases/latest/)
* RSS Suffix - [details](https://development.azurecurve.co.uk/classicpress-plugins/rss-suffix/) / [download](https://github.com/azurecurve/azrcrv-rss-suffix/releases/latest/)
* Series Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/series-index/) / [download](https://github.com/azurecurve/azrcrv-series-index/releases/latest/)
* Shortcodes in Comments - [details](https://development.azurecurve.co.uk/classicpress-plugins/shortcodes-in-comments/) / [download](https://github.com/azurecurve/azrcrv-shortcodes-in-comments/releases/latest/)
* Shortcodes in Widgets - [details](https://development.azurecurve.co.uk/classicpress-plugins/shortcodes-in-widgets/) / [download](https://github.com/azurecurve/azrcrv-shortcodes-in-widgets/releases/latest/)
* SMTP - [details](https://development.azurecurve.co.uk/classicpress-plugins/smtp/) / [download](https://github.com/azurecurve/azrcrv-smtp/releases/latest/)
* Snippets - [details](https://development.azurecurve.co.uk/classicpress-plugins/snippets/) / [download](https://github.com/azurecurve/azrcrv-snippets/releases/latest/)
* String Inspector - [details](https://development.azurecurve.co.uk/classicpress-plugins/string-inspector/) / [download](https://github.com/azurecurve/azrcrv-string-inspector/releases/latest/)
* Strong Password Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/strong-password-generator/) / [download](https://github.com/azurecurve/azrcrv-strong-password-generator/releases/latest/)
* Tag Cloud - [details](https://development.azurecurve.co.uk/classicpress-plugins/tag-cloud/) / [download](https://github.com/azurecurve/azrcrv-tag-cloud/releases/latest/)
* Taxonomy Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/taxonomy-index/) / [download](https://github.com/azurecurve/azrcrv-taxonomy-index/releases/latest/)
* Taxonomy Order - [details](https://development.azurecurve.co.uk/classicpress-plugins/taxonomy-order/) / [download](https://github.com/azurecurve/azrcrv-taxonomy-order/releases/latest/)
* Theme Switcher - [details](https://development.azurecurve.co.uk/classicpress-plugins/theme-switcher/) / [download](https://github.com/azurecurve/azrcrv-theme-switcher/releases/latest/)
* Timelines - [details](https://development.azurecurve.co.uk/classicpress-plugins/timelines) / [download](https://github.com/azurecurve/azrcrv-timelines/releases/latest/)
* Toggle Show/Hide - [details](https://development.azurecurve.co.uk/classicpress-plugins/toggle-showhide/) / [download](https://github.com/azurecurve/azrcrv-toggle-showhide/releases/latest/)
* Update Admin Menu - [details](https://development.azurecurve.co.uk/classicpress-plugins/update-admin-menu/) / [download](https://github.com/azurecurve/azrcrv-update-admin-menu/releases/latest/)
* URL Shortener - [details](https://development.azurecurve.co.uk/classicpress-plugins/url-shortener/) / [download](https://github.com/azurecurve/azrcrv-url-shortener/releases/latest/)
* Username Protection - [details](https://development.azurecurve.co.uk/classicpress-plugins/username-protection/) / [download](https://github.com/azurecurve/azrcrv-username-protection/releases/latest/)
* View Counter - [details](https://development.azurecurve.co.uk/classicpress-plugins/view-counter/) / [download](https://github.com/azurecurve/azrcrv-view-counter/releases/latest/)
* Widget Announcements - [details](https://development.azurecurve.co.uk/classicpress-plugins/widget-announcements/) / [download](https://github.com/azurecurve/azrcrv-widget-announcements/releases/latest/)
