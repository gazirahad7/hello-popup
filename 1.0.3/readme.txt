=== Hello Popup ===
Contributors: gazirahad7
Tags: popup, alert, modal, notification, marketing
Requires at least: 5.2
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0.3
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Create a popup from six templates, choose the pages where it appears, and open it on a timer or when a visitor clicks a button.

== Description ==

Use Hello Popup to announce new products, invite visitors to a workshop, share a coupon, or link to a signup form, download, or survey. Manage one popup from the Hello Popup menu in your WordPress dashboard.

= Choose a layout =

Start with Classic or choose one of six templates: New arrivals, Workshop invitation, Welcome offer, Newsletter invitation, Downloadable guide, and Feedback survey. Three designs appear in the editor. Select **Show more** to browse all six.

Choosing a template fills in the draft text, banner, and button style. Edit the details, set the destination URL, and use **Preview popup** to see your template before saving. The button can open the link in the same tab or a new tab. Add a shortcode to display content from another plugin inside the published popup.

= Choose when the popup opens =

Select the pages where the popup should appear. Enable **Open on page load** and set a delay in milliseconds, or add the CSS class `hp-show-popup-btn` to a button on a selected page so visitors can open it themselves. Set how many hours to wait before automatically showing the popup again after a visitor closes it.

== Installation ==

1. Install and activate Hello Popup from **Plugins > Add New** in WordPress.
2. Open **Hello Popup** in the dashboard. Choose a layout and edit your content.
3. Under **Display rules**, enable the popup and select at least one page. Choose how the popup opens.
4. Select **Save settings**, then visit a selected page to check the result.

== Frequently Asked Questions ==

= What happens to my existing popup when I upgrade from 1.0.2? =

Your popup uses the Classic layout and your saved settings. You can switch to a template when you are ready.

= How do I use the newsletter, download, and coupon templates? =

For a newsletter or survey, point the button to your signup or survey page, or paste an existing form shortcode into **Popup content**. For a download, enter the URL of your file or download page. For a welcome offer, enter an active coupon code from your store and match the offer text to its discount.

= Why does my popup appear in the editor but not on my page? =

Check that **Enable popup** is on and that the page is selected. For automatic display, also enable **Open on page load**. If you recently closed the popup in that browser, the hide duration can delay its next automatic appearance. A button with the manual trigger class can still open it.

= Can I customize the styling? =

Yes. Set the button and close icon colors in the editor and add CSS in the **Custom CSS** section under **Timing and controls**. Shortcodes render on the published page.

= How does the popup remember when I closed it? =

Hello Popup stores the time of dismissal in your browser's local storage under the key `helloPopupClosedAt`.

== Screenshots ==

1. Popup preview on the frontend
2. Popup settings page in the WordPress dashboard
3. Page selection for popup display

== Changelog ==

= 1.0.3 =
* Added six editable popup templates, a template picker, and a full-size draft preview.
* Added an option to open the call-to-action link in a new tab.
* Updated the settings layout and guided tour. The save area shows pending changes and save feedback.
* Improved custom CSS validation so oversized input is reported before settings are saved.
* Tested with WordPress 7.2 and PHP 8.6.1.

= 1.0.2 =
* Enabled sticky Save button that appears on scroll-up
* Integrated `wp.codeEditor` for better custom CSS editing experience
* Limited custom CSS input length to 10000 characters and added sanitization
* Improved settings panel responsiveness and layout inside `.hp-container`

= 1.0.1 =
* include register_setting() sanitized type
* remove load_plugin_textdomain()

= 1.0.0 =
* Initial release with full popup settings, page targeting, shortcode support, and fade animations.

== Upgrade Notice ==

= 1.0.3 =
Adds six popup templates, a full-size draft preview, and a new-tab link option. Existing popups continue to use the Classic layout.
