=== MenuRoom Lunch Budget ===
Contributors: oden-wq
Tags: calculator, planning, shortcode
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.2
License: MIT
License URI: https://opensource.org/license/mit/

Compare restaurant and packed lunches using your own prices. No account, API or external requests.

== Description ==

Add [menuroom_lunch_budget] to a Shortcode block, page or post.
Enter all prices in the same currency, including drinks and fees you want to compare. This does not retrieve menus or exchange rates.

Calculations take place in the visitor's browser. The plugin makes no external requests and creates no cookies, local storage, database records or telemetry. Your ordinary website hosting can still log page visits. Downloaded results remain on the visitor's device unless they share them.

The optional related-site link is off by default. To display it, use [menuroom_lunch_budget show_link="yes"]. Multiple widgets on one page work independently. Local CSS follows the visitor's light/dark preference. JavaScript is required.

Project website: [MenuRoom — restaurant menus and lunch inspiration](https://menuroom.com/). No subscription or service account is required.

== Installation ==

1. Upload the release ZIP through Plugins > Add New > Upload Plugin.
2. Activate the plugin.
3. Place [menuroom_lunch_budget] in a Shortcode block and publish the page.

== Frequently Asked Questions ==

= Does the plugin send entered information anywhere? =

No. All computation is local to the browser, and no values are saved by this plugin. Reloading the page resets entered information.

= Is the related-site link mandatory? =

No. It is absent by default and appears only when the page author sets show_link="yes".

= Does it need access to the service API? =

No. It is a standalone planning tool, not a connection to a private backend.

== Screenshots ==

1. Calculator in a light theme.
2. Mobile layout in a dark theme.

== Changelog ==

= 1.0.2 =
* Use distinctive product prefixes to prevent conflicts with other plugins.


= 1.0.1 =
* Keep visitor text in readonly result fields so WordPress emoji rendering cannot make external image requests.

= 1.0.0 =
* Initial standalone WordPress release.
