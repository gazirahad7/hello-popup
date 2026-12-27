<?php
if (! defined('ABSPATH')) {
    exit;
}

$hello_popup_presets        = \HELLOPOPUP\Inc\Classes\Presets::all();
$hello_popup_selected_design = \HELLOPOPUP\Inc\Classes\Presets::sanitize(get_option('hello_popup_preset', 'classic'));
$hello_popup_pages          = get_pages();
$hello_popup_selected_pages = array_map('absint', (array) get_option('hello_popup_selected_pages', []));
$hello_popup_image          = get_option('hello_popup_image', '');

// Native color inputs need six digits, including when older settings use shorthand.
$hello_popup_color_value = static function ($option) {
    $color = sanitize_hex_color(get_option($option, '#000000')) ?: '#000000';
    return strlen($color) === 4 ? preg_replace('/([a-f0-9])/i', '$1$1', $color) : $color;
};
?>
<div class="wrap hp-settings">
    <header class="hp-header">
        <div class="hp-brand">
            <img src="<?php echo esc_url(HELLO_POPUP_URL . '/src/images/hello-popup.png'); ?>" width="52" height="52" alt="">
            <h1><?php esc_html_e('Hello Popup settings', 'hello-popup'); ?></h1>
        </div>
        <button type="button" id="start-tour-btn" class="button">
            <span class="dashicons dashicons-controls-play" aria-hidden="true"></span>
            <?php esc_html_e('Start Guide', 'hello-popup'); ?>
        </button>
    </header>
    <form id="hello-popup-settings-form" method="post">
        <?php wp_nonce_field('hello_popup_settings_nonce', 'hello_popup_settings_nonce_field'); ?>
        <input type="hidden" name="action" value="save_hello_popup_settings">
        <input type="hidden" name="hello_popup_preset" value="<?php echo esc_attr($hello_popup_selected_design); ?>">
        <section class="hp-card hp-layout-row" aria-labelledby="hp-layout-label">
            <div class="hp-layout-summary">
                <h2 id="hp-layout-label"><span class="dashicons dashicons-grid-view" aria-hidden="true"></span><?php esc_html_e('Popup layout', 'hello-popup'); ?></h2>
                <span class="hp-layout-selection">
                    <?php esc_html_e('Selected', 'hello-popup'); ?>
                    <strong id="hp-layout-name"><?php echo esc_html($hello_popup_presets[$hello_popup_selected_design]['name'] ?? __('Classic layout', 'hello-popup')); ?></strong>
                </span>
            </div>
            <button type="button" class="button" id="hp-browse-templates" aria-haspopup="dialog" aria-controls="hp-template-picker"><?php esc_html_e('Show more', 'hello-popup'); ?></button>
            <div class="hp-template-grid hp-featured-grid">
                <?php foreach (array_slice($hello_popup_presets, 0, 3, true) as $hello_popup_design => $hello_popup_content) : ?>
                    <?php include __DIR__ . '/template-card.php'; ?>
                <?php endforeach; ?>
            </div>
            <p class="description hp-featured-help"><?php esc_html_e('Choosing a template replaces the draft text, banner and button color.', 'hello-popup'); ?></p>
        </section>
        <dialog id="hp-template-picker" aria-labelledby="hp-templates-title">
            <div class="hp-picker-heading">
                <h2 id="hp-templates-title"><?php esc_html_e('Featured templates', 'hello-popup'); ?></h2>
                <button type="button" class="button" id="hp-picker-close" autofocus><?php esc_html_e('Close', 'hello-popup'); ?></button>
            </div>
            <div class="hp-picker-body">
                <p class="description"><?php esc_html_e('Choose a starting design to replace the draft text, banner and button color. Edit the details below, then save.', 'hello-popup'); ?></p>
                <div class="hp-template-grid">
                    <?php foreach ($hello_popup_presets as $hello_popup_design => $hello_popup_content) : ?>
                        <?php include __DIR__ . '/template-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="button-link hp-classic-choice" data-design="classic" aria-pressed="<?php echo $hello_popup_selected_design === 'classic' ? 'true' : 'false'; ?>"><?php esc_html_e('Classic layout', 'hello-popup'); ?></button>
            </div>
        </dialog>
        <div class="hp-columns">
            <div class="hp-stack">
                <section class="hp-card">
                    <h2><span class="dashicons dashicons-edit"
                            aria-hidden="true"></span><?php esc_html_e('Popup content', 'hello-popup'); ?></h2>
                    <label for="hello_popup_title"><?php esc_html_e('Title', 'hello-popup'); ?></label>
                    <input type="text" id="hello_popup_title" name="hello_popup_title"
                        value="<?php echo esc_attr(get_option('hello_popup_title', '')); ?>">
                    <label for="hello_popup_message"><?php esc_html_e('Message', 'hello-popup'); ?></label>
                    <textarea id="hello_popup_message" name="hello_popup_message"
                        rows="4"><?php echo esc_textarea(get_option('hello_popup_message', '')); ?></textarea>
                    <label
                        for="hello_popup_shortcode"><?php esc_html_e('Shortcode (optional)', 'hello-popup'); ?></label>
                    <input type="text" id="hello_popup_shortcode" name="hello_popup_shortcode"
                        value="<?php echo esc_attr(get_option('hello_popup_shortcode', '')); ?>"
                        placeholder="[your-shortcode]" aria-describedby="hp-shortcode-help">
                    <p class="description" id="hp-shortcode-help">
                        <?php esc_html_e('Embed a form or other shortcode below the message.', 'hello-popup'); ?></p>
                </section>

                <section class="hp-card">
                    <h2><span class="dashicons dashicons-format-image"
                            aria-hidden="true"></span><?php esc_html_e('Banner image', 'hello-popup'); ?></h2>
                    <input type="hidden" id="hello_popup_image" name="hello_popup_image"
                        value="<?php echo esc_attr($hello_popup_image); ?>">
                    <div class="hp-banner">
                        <div class="hp-thumb">
                            <span class="dashicons dashicons-format-image" aria-hidden="true"></span>
                            <img id="popup_image_preview" alt="<?php esc_attr_e('Selected banner', 'hello-popup'); ?>"
                                <?php if ($hello_popup_image) : ?>src="<?php echo esc_url($hello_popup_image); ?>"
                                <?php else : ?>hidden<?php endif; ?>>
                        </div>
                        <div class="hp-banner-actions">
                            <button type="button" id="popup_image_button"
                                class="button"><?php echo $hello_popup_image ? esc_html__('Change image', 'hello-popup') : esc_html__('Select image', 'hello-popup'); ?></button>
                            <button type="button" id="popup_image_remove" class="button-link button-link-delete"
                                <?php if (!$hello_popup_image) : ?>hidden<?php endif; ?>><?php esc_html_e('Remove image', 'hello-popup'); ?></button>
                        </div>
                    </div>
                </section>

                <section class="hp-card">
                    <h2><span class="dashicons dashicons-admin-links"
                            aria-hidden="true"></span><?php esc_html_e('Call to action', 'hello-popup'); ?></h2>
                    <div class="hp-coupon-field" <?php if ($hello_popup_selected_design !== 'coupon') : ?>hidden<?php endif; ?>>
                        <label for="hello_popup_coupon_code"><?php esc_html_e('Coupon code', 'hello-popup'); ?></label>
                        <input type="text" id="hello_popup_coupon_code" name="hello_popup_coupon_code" value="<?php echo esc_attr(get_option('hello_popup_coupon_code', '')); ?>" aria-describedby="hp-coupon-help">
                        <p class="description" id="hp-coupon-help"><?php esc_html_e('Use an active code from your store and match the offer text to its discount.', 'hello-popup'); ?></p>
                    </div>
                    <label for="hello_popup_cta_text"><?php esc_html_e('Button text', 'hello-popup'); ?></label>
                    <input type="text" id="hello_popup_cta_text" name="hello_popup_cta_text"
                        value="<?php echo esc_attr(get_option('hello_popup_cta_text', '')); ?>">
                    <div class="hp-destination">
                        <label for="hello_popup_cta_url"><?php esc_html_e('Destination URL', 'hello-popup'); ?></label>
                        <input type="url" id="hello_popup_cta_url" name="hello_popup_cta_url"
                            value="<?php echo esc_attr(get_option('hello_popup_cta_url', '')); ?>"
                            placeholder="https://example.com" aria-describedby="hp-cta-help">
                        <label class="hp-check">
                            <input type="checkbox" name="hello_popup_cta_new_tab" value="1"
                                <?php checked(get_option('hello_popup_cta_new_tab', 0), 1); ?>>
                            <?php esc_html_e('Open link in a new tab', 'hello-popup'); ?>
                        </label>
                    </div>
                    <p class="description" id="hp-cta-help">
                        <?php esc_html_e('Add button text and a destination URL to show the button in your popup.', 'hello-popup'); ?>
                    </p>
                    <label for="hello_popup_cta_color"><?php esc_html_e('Button color', 'hello-popup'); ?></label>
                    <input type="color" id="hello_popup_cta_color" name="hello_popup_cta_color"
                        value="<?php echo esc_attr($hello_popup_color_value('hello_popup_cta_color')); ?>">
                </section>
            </div>
            <div class="hp-stack">
                <section class="hp-card">
                    <h2><span class="dashicons dashicons-visibility"
                            aria-hidden="true"></span><?php esc_html_e('Display rules', 'hello-popup'); ?></h2>
                    <label class="hp-toggle">
                        <?php esc_html_e('Enable popup', 'hello-popup'); ?>
                        <input type="checkbox" id="hello_popup_enabled" name="hello_popup_enabled" value="1"
                            <?php checked(get_option('hello_popup_enabled', 1), 1); ?>>
                        <span id="enable-toggle" class="hp-slider" aria-hidden="true"></span>
                    </label>
                    <label class="hp-toggle">
                        <?php esc_html_e('Open on page load', 'hello-popup'); ?>
                        <input type="checkbox" id="hello_popup_auto_show" name="hello_popup_auto_show" value="1"
                            <?php checked(get_option('hello_popup_auto_show', 1), 1); ?>>
                        <span class="hp-slider" aria-hidden="true"></span>
                    </label>
                    <fieldset class="hp-pages">
                        <legend><?php esc_html_e('Show on these pages', 'hello-popup'); ?></legend>
                        <div class="hp-multiselect-wrapper">
                            <?php foreach ($hello_popup_pages as $hello_popup_page) : ?>
                            <label>
                                <input type="checkbox" name="hello_popup_selected_pages[]"
                                    value="<?php echo esc_attr($hello_popup_page->ID); ?>"
                                    <?php checked(in_array((int) $hello_popup_page->ID, $hello_popup_selected_pages, true)); ?>>
                                <?php echo esc_html($hello_popup_page->post_title); ?>
                            </label>
                            <?php endforeach; ?>
                            <?php if (!$hello_popup_pages) : ?><p>
                                <?php esc_html_e('Publish a page to make it available here.', 'hello-popup'); ?></p>
                            <?php endif; ?>
                        </div>
                        <p class="description">
                            <?php esc_html_e('Select at least one page to display the popup.', 'hello-popup'); ?></p>
                    </fieldset>
                </section>

                <section class="hp-card">
                    <h2><span class="dashicons dashicons-clock"
                            aria-hidden="true"></span><?php esc_html_e('Timing and controls', 'hello-popup'); ?></h2>
                    <label
                        for="hello_popup_delay"><?php esc_html_e('Opening delay (milliseconds)', 'hello-popup'); ?></label>
                    <input type="number" id="hello_popup_delay" name="hello_popup_delay"
                        value="<?php echo esc_attr(get_option('hello_popup_delay', 1500)); ?>" min="0">
                    <label
                        for="hello_popup_expiry"><?php esc_html_e('Hide after closing (hours)', 'hello-popup'); ?></label>
                    <input type="number" id="hello_popup_expiry" name="hello_popup_expiry"
                        value="<?php echo esc_attr(get_option('hello_popup_expiry', 24)); ?>" min="0" aria-describedby="hello-popup-expiry-help">
                    <p id="hello-popup-expiry-help" class="description"><?php esc_html_e('Set to 0 to allow the popup to open again on the next page load.', 'hello-popup'); ?></p>
                    <label
                        for="hello_popup_close_btn_color"><?php esc_html_e('Close icon color', 'hello-popup'); ?></label>
                    <input type="color" id="hello_popup_close_btn_color" name="hello_popup_close_btn_color"
                        value="<?php echo esc_attr($hello_popup_color_value('hello_popup_close_btn_color')); ?>">
                    <label for="popup_trigger_class"><?php esc_html_e('Manual trigger class', 'hello-popup'); ?></label>
                    <div class="hp-inline">
                        <input type="text" id="popup_trigger_class" value="hp-show-popup-btn" readonly
                            aria-describedby="hp-trigger-help">
                        <button type="button" id="copy_trigger_class_btn"
                            class="button"><?php esc_html_e('Copy', 'hello-popup'); ?></button>
                    </div>
                    <p class="description" id="hp-trigger-help">
                        <?php esc_html_e('Add this class to a button on a selected page to open the popup.', 'hello-popup'); ?>
                    </p>
                </section>

                <section class="hp-card hp-css">
                    <h2><label for="hello_popup_custom_css"><span class="dashicons dashicons-editor-code"
                                aria-hidden="true"></span><?php esc_html_e('Custom CSS', 'hello-popup'); ?></label></h2>
                    <textarea id="hello_popup_custom_css" name="hello_popup_custom_css" rows="6" class="large-text code"
                        placeholder="#hp-modal {}"><?php echo esc_textarea(get_option('hello_popup_custom_css', '')); ?></textarea>
                </section>
            </div>
        </div>
        <footer class="hp-save-bar">
            <span id="hello-popup-settings-message" role="status"></span>
            <button type="button" id="hp-preview-open" class="button" <?php if ($hello_popup_selected_design === 'classic') : ?>hidden<?php endif; ?>><?php esc_html_e('Preview popup', 'hello-popup'); ?></button>
            <button type="submit" id="save-settings"
                class="button button-primary"><?php esc_html_e('Save settings', 'hello-popup'); ?></button>
        </footer>
    </form>
    <dialog class="hp-preview-dialog" aria-label="<?php esc_attr_e('Popup preview', 'hello-popup'); ?>">
        <div class="hp-designed-dialog"></div>
        <button type="button" class="hp-preview-close" aria-label="<?php esc_attr_e('Close preview', 'hello-popup'); ?>">&times;</button>
        <p class="hp-preview-note" hidden><?php esc_html_e('Shortcode content appears on the published page.', 'hello-popup'); ?></p>
    </dialog>
</div>
