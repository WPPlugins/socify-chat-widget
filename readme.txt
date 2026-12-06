=== Socify Chat Widget ===
Contributors: bbinita
Tags: chat, chat widget, live chat, chatbot, customer support
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embeds the Socify chat widget on your WordPress site with a widget key, theme colour, custom icon, panel size and per-page exclusions.

== Description ==

Socify Chat Widget adds the Socify chat widget to the front end of your WordPress site. Configure everything from Settings > Socify Chat; no code editing required.

**Features**

* Enable or disable the widget with one toggle
* Widget key setting (required to activate the widget)
* Theme colour
* Custom launcher icon URL
* Custom chat panel width and height
* Option to hide the widget for logged-in administrators
* Exclude the widget from specific posts or pages by ID

= External services =

This plugin connects to the Socify chat service (https://socifyapp.com) to display a chat widget on your site. It does nothing until the site owner enters a Socify widget key in Settings > Socify Chat and enables the widget.

Once enabled, the plugin loads the widget script (widget.js) on front-end pages, served from an Amazon S3 bucket operated for Socify. When a visitor uses the chat, the messages they type are sent to the Socify service, together with your widget key, so that your Socify assistant can reply.

The widget is not loaded in wp-admin, and you can turn it off at any time or exclude individual pages.

Socify service links:

* [Terms and Conditions](https://socifyapp.com/terms-and-conditions)
* [Privacy Policy](https://socifyapp.com/privacy-policy)
* [Return and Refund Policy](https://socifyapp.com/return-and-refund-policy)

== Installation ==

1. Upload the `socify-chat-widget` folder to `/wp-content/plugins/`, or upload the zip via Plugins > Add New > Upload Plugin.
2. Activate the plugin through the Plugins menu.
3. Go to Settings > Socify Chat.
4. Enter your Widget Key, adjust the appearance options, and save.

== Frequently Asked Questions ==

= Where do I get a widget key? =

Your widget key is provided in your Socify account dashboard.

= The widget is not showing up. =

Check that the widget is enabled, a widget key is entered, the current page is not in the exclusion list, and "hide for admins" is not on while you are logged in as an admin.

= How do I hide the widget on certain pages? =

Enter a comma-separated list of post or page IDs in the exclusion field on the settings page.

== Changelog ==

= 2.0.0 =
* Settings page with widget key, colour, icon, panel size, admin visibility and per-page exclusions.

== Upgrade Notice ==

= 2.0.0 =
Adds appearance and visibility settings.
