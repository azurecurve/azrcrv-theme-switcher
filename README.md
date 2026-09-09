# [Theme Switcher](https://development.azurecurve.co.uk/classicpress-plugins/theme-switcher/)
![Plugin Banner](/assets/images/banner-1544x500.png)

Theme Switcher lets site visitors switch between installed themes from the front end of your ClassicPress site.

## Description

Theme Switcher lets site visitors switch between installed themes from the front end of your ClassicPress site. A cookie stores each user's preference, so their choice persists across visits.

**Features:**

* Classic widget, `[theme_switcher]` shortcode, and template function
* Dropdown or list display
* Configurable cookie lifetime (or session cookie)
* Restrict switching to logged-in users or admins only
* Optional "reset to site default" entry
* Filter themes by prefix or substring
* Multisite network allow-list support
* Namespaced `azrcrv-ts-*` CSS classes on all front-end output — easy to style from your theme
* No inline styles or inline JavaScript
* Progressive enhancement: dropdown navigates on change when JS is available, falls back to a submit button without JS
* CSRF protection via nonces on all switch requests

## Installation

1. Upload the `azrcrv-theme-switcher` folder to `/wp-content/plugins/`.
2. Activate the plugin via **Plugins** in the admin.
3. Configure via **azurecurve → Theme Switcher**.
4. Add the widget, use the `[theme_switcher]` shortcode, or call `azc_ts_theme_switcher()` from a template.

## Frequently Asked Questions

## Changelog

### [Version 2.0.2](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v2.0.2)

* Update readme.md and remove readme.txt (not required for ClassicPress).
* Update azurecurve menu.

### [Version 2.0.1](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v2.0.1)

* Upgrade UpdateClient.
* Update azurecurve plugins list.
* Replace jquery with vanilla js.

### [Version 2.0.0](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v2.0.0)

* Restructured to namespace-based, multi-file architecture matching azurecurve plugin family standards.
* Added tabbed settings page with all configurable options.
* Added `[theme_switcher]` shortcode.
* Added configurable cookie lifetime.
* Added access restriction (logged-in / admins only).
* Added "reset to site default" option.
* Added full `azrcrv-ts-*` CSS class coverage on all front-end elements.
* Added enqueued front-end stylesheet and script (no inline styles/JS).
* Progressive dropdown enhancement with no-JS form fallback.
* Added `uninstall.php`.
* Text domain updated to `azrcrv-ts`.

### [Version 1.3.0](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.3.0)

* Security hardening: nonce verification, theme name validation, URL generation via add_query_arg().

### [Version 1.2.9](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.9)

* Update plugin header for compatibility with ClasssicPress v2.

### [Version 1.2.8](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.8)

* Update plugin header and readme for compatibility with ClassicPress Directory v2.
* Update Update Manager to version 2.5.0.

### [Version 1.2.7](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.7)

* Update readme file for compatibility with ClassicPress Directory.

### [Version 1.2.6](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.6)

* Update readme files.
* Update language template.
* Fix bug with azurecurve menu.

### [Version 1.2.5](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.5)

* Update azurecurve menu.
* Update readme files.

### [Version 1.2.4](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.4)

* Update azurecurve logo.

### [Version 1.2.3](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.3)

* Fix bug with version number.

### [Version 1.2.2](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.2)

* Fix bug with incorrect spelling in pluginimages foldername.

### [Version 1.2.1](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.1)

* Change use of deprecated class declaration.
* Fix bugs causing undeclared variable errors in widget creation.
* Update azurecurve menu.

### [Version 1.2.0](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.2.0)

* Fix plugin action link to use admin_url() function.
* Add plugin icon and banner.
* Update azurecurve plugin menu.

### [Version 1.1.6](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.1.6)

* Fix bug which broke plugin.
* Fix unassigned ts variable bug.

### [Version 1.1.5](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.1.5)

* Fix bug with plugin menu.
* Update plugin menu css.

### [Version 1.1.4](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.1.4)

* Change class name to avoid clash with method name.
* Upgrade azurecurve plugin to store available plugins in options.

### [Version 1.1.3](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.1.3)

* Update Update Manager class to v2.0.0.
* Update action link.
* Update azurecurve menu icon with compressed image.

### [Version 1.1.2](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.1.2)

* Correct problem with version number.

### [Version 1.1.1](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.1.1)

* Remove duplicate load language function.

### [Version 1.1.0](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.1.0)

* Add integration with Update Manager for automatic updates.
* Fix issue with display of azurecurve menu.
* Change settings page heading.
* Add load_plugin_textdomain to handle translations.

### [Version 1.0.1](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.0.1)

* Update azurecurve menu for easier maintenance.
* Move require of azurecurve menu below security check.

### [Version 1.0.0](https://github.com/azurecurve/azrcrv-theme-switcher/releases/tag/v1.0.0)

* Initial release for ClassicPress forked from azurecurve Theme Switcher which was forked from Theme Switcher.
 **azurecurve** was one of the first plugin developers to start developing for Classicpress; all plugins are available from [azurecurve Development](https://development.azurecurve.co.uk/) and are integrated with the [Update Manager plugin](https://directory.classicpress.net/plugins/update-manager) for fully integrated, no hassle, updates.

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
