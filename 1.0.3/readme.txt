=== Hello Popup ===
Contributors: gazirahad7
Tags: popup, modal, newsletter, coupon, announcement
Requires at least: 5.2
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0.3
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Create a popup for offers, newsletter signups, or downloads. Choose from six templates and control where and when it opens.

== Description ==

**Hello Popup is an all-in-one popup solution for WordPress.** Share a discount code, invite readers to join your newsletter, or offer a downloadable guide. Design your popup in the dashboard and choose the pages where it appears.

= Six editable templates =

* **Welcome offer** — Display a coupon code from your store and link to your shop.
* **Newsletter invitation** — Embed a signup form with a shortcode or link to your signup page.
* **Downloadable guide** — Pair a cover image with a button that opens your file or download page.
* **New arrivals** — Feature a product photo and link to the collection.
* **Workshop invitation** — Announce an event and send visitors to your booking page.
* **Feedback survey** — Ask visitors about their experience and link to a survey.

= Customize and preview your popup =

The editor shows three featured designs. Select **Show more** to browse all six or choose **Classic layout**. Picking a template replaces the draft text, image, and button color. Use **Preview popup** to review your edits to any of the six templates before saving.

Add a button label and destination URL, then choose whether the link opens in the same tab or a new one. You can also add a form shortcode, change the close icon color, and fine-tune the design with custom CSS.

= Control where and when it opens =

* **Page selection** — Choose the pages where visitors can see the popup.
* **Automatic opening** — Enable **Open on page load** and set a delay in milliseconds. For example, enter `3000` to wait three seconds.
* **Click to open** — Add the CSS class `hp-show-popup-btn` to a button on a selected page. Turn off **Open on page load** for a click-only popup.
* **Repeat visits** — Set **Hide after closing (hours)** to control when the popup can open automatically again. Set this to 0 to allow automatic opening on the next selected page load. Visitors can still reopen it with the button.

== Installation ==

1. Install and activate Hello Popup from **Plugins > Add New** in WordPress.
2. Open **Hello Popup** in the dashboard. Choose a layout and edit your content.
3. Under **Display rules**, enable the popup and select at least one page. Choose how the popup opens.
4. Select **Save settings**, then visit a selected page to check the result.

== Frequently Asked Questions ==

= What happens to my existing popup when I upgrade from 1.0.2? =

Your popup uses the Classic layout and your saved settings. You can switch to a template when you are ready.

= Can I show different popups on different pages? =

Hello Popup manages one active popup. All selected pages use the same design, content, and timing.

= How do I add a newsletter form? =

Copy the shortcode from your form plugin into **Shortcode (optional)** under **Popup content**. Save your settings and visit a selected page to test the form. Shortcodes render on the published page.

= How do I set up a discount code? =

Create a coupon in your store, choose **Welcome offer**, and replace the sample code with your active code. Update the offer text to match the discount. Your store applies the discount at checkout.

= Why does my popup appear in the editor but not on my page? =

Check that **Enable popup** is on and that the page is selected. For automatic display, also enable **Open on page load**. If you recently closed the popup in that browser, the hide duration can delay its next automatic appearance. A button with the manual trigger class can still open it.

= How does the popup remember when I closed it? =

Hello Popup stores the time of dismissal in your browser's local storage under the key `helloPopupClosedAt`.

== Screenshots ==

1. Popup preview on the frontend
2. Popup settings page in the WordPress dashboard
3. Page selection for popup display

== Changelog ==

= 1.0.3 =
* Set the hide duration to zero to show the popup again on the next eligible page load.
* Added six templates for offers, newsletters, downloads, product launches, workshops, and surveys.
* Added a gallery with three featured designs and a **Show more** button to browse all six.
* Added a full-size preview for template drafts and a coupon code field for **Welcome offer**.
* Added the option to open the call-to-action link in a new tab.
* Updated the settings layout, guided tour, and plugin logo. The save area now shows unsaved changes and confirms successful saves.
* The editor now checks the 10,000-character limit for custom CSS before saving any settings.
* Popup markup, scripts, and styles now load only on selected pages while the popup is enabled.
* Verified that upgrading from 1.0.2 preserves saved settings and the Classic layout on WordPress 7.2 with PHP 8.6.1.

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
Preview six new templates and choose whether links open in a new tab. Your existing popup keeps its saved settings and Classic layout.
