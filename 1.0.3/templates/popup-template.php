<?php
if (! defined('ABSPATH')) {
    exit;
}

if (! get_option('hello_popup_enabled')) {
    return;
}

$hello_popup_design = \HELLOPOPUP\Inc\Classes\Presets::sanitize(get_option('hello_popup_preset', 'classic'));
$hello_popup_content = [
    'title'       => get_option('hello_popup_title', 'Welcome!'),
    'message'     => get_option('hello_popup_message', 'Thanks for visiting.'),
    'image'       => (string) get_option('hello_popup_image', ''),
    'cta_text'    => trim((string) get_option('hello_popup_cta_text', '')),
    'cta_url'     => esc_url_raw(get_option('hello_popup_cta_url', '')),
    'cta_color'   => get_option('hello_popup_cta_color', '#000000'),
    'new_tab'     => get_option('hello_popup_cta_new_tab', false),
    'close_color' => get_option('hello_popup_close_btn_color', '#000000'),
    'coupon_code' => get_option('hello_popup_coupon_code', ''),
];
$hello_popup_shortcode = get_option('hello_popup_shortcode', '');
?>
<div id="hp-modal" data-delay="<?php echo esc_attr((int) get_option('hello_popup_delay', 1500)); ?>">
    <div class="hp-overlay"></div>
    <?php if ($hello_popup_design === 'classic') : ?>
        <div class="hp-container">
            <span class="hp-close" style="color: <?php echo esc_attr($hello_popup_content['close_color']); ?>;">&times;</span>
            <?php if ($hello_popup_content['image']) : ?>
                <?php $hello_popup_attachment_id = attachment_url_to_postid($hello_popup_content['image']); ?>
                <?php if ($hello_popup_attachment_id) : ?>
                    <?php echo wp_get_attachment_image($hello_popup_attachment_id, 'full'); ?>
                <?php else : ?>
                    <img src="<?php echo esc_url($hello_popup_content['image']); ?>" alt="">
                <?php endif; ?>
            <?php endif; ?>
            <div class="hp-content">
                <h2 class="hp-popup-title"><?php echo esc_html($hello_popup_content['title']); ?></h2>
                <p class="hp-popup-description"><?php echo esc_html(stripslashes($hello_popup_content['message'])); ?></p>
            </div>
            <?php if ($hello_popup_content['cta_text'] !== '' && $hello_popup_content['cta_url'] !== '') : ?>
                <div class="hp-cta-button-wrapper">
                    <a href="<?php echo esc_url($hello_popup_content['cta_url']); ?>" class="hp-cta-button"
                        <?php if ($hello_popup_content['new_tab']) : ?>target="_blank" rel="noopener"<?php endif; ?>
                        style="background-color: <?php echo esc_attr($hello_popup_content['cta_color']); ?>;">
                        <?php echo esc_html($hello_popup_content['cta_text']); ?>
                    </a>
                </div>
            <?php endif; ?>
            <div class="hp-shortcode">
                <?php if ($hello_popup_shortcode) : ?><p><?php echo do_shortcode(stripslashes($hello_popup_shortcode)); ?></p><?php endif; ?>
            </div>
        </div>
    <?php else : ?>
        <div class="hp-designed-dialog" role="dialog" aria-labelledby="hp-design-title">
            <?php $hello_popup_is_preview = false; include __DIR__ . '/preset-content.php'; ?>
        </div>
    <?php endif; ?>
</div>
