<?php
if (! defined('ABSPATH') || ! get_option('hello_popup_enabled')) {
    return;
}

$design = \HELLOPOPUP\Inc\Classes\Presets::sanitize(get_option('hello_popup_preset', 'classic'));
$popup = [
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
$shortcode = get_option('hello_popup_shortcode', '');
?>
<div id="hp-modal" data-delay="<?php echo esc_attr((int) get_option('hello_popup_delay', 1500)); ?>">
    <div class="hp-overlay"></div>
    <?php if ($design === 'classic') : ?>
        <div class="hp-container">
            <span class="hp-close" style="color: <?php echo esc_attr($popup['close_color']); ?>;">&times;</span>
            <?php if ($popup['image']) : ?>
                <?php $attachment_id = attachment_url_to_postid($popup['image']); ?>
                <?php if ($attachment_id) : ?>
                    <?php echo wp_get_attachment_image($attachment_id, 'full'); ?>
                <?php else : ?>
                    <img src="<?php echo esc_url($popup['image']); ?>" alt="">
                <?php endif; ?>
            <?php endif; ?>
            <div class="hp-content">
                <h2 class="hp-popup-title"><?php echo esc_html($popup['title']); ?></h2>
                <p class="hp-popup-description"><?php echo esc_html(stripslashes($popup['message'])); ?></p>
            </div>
            <?php if ($popup['cta_text'] !== '' && $popup['cta_url'] !== '') : ?>
                <div class="hp-cta-button-wrapper">
                    <a href="<?php echo esc_url($popup['cta_url']); ?>" class="hp-cta-button"
                        <?php if ($popup['new_tab']) : ?>target="_blank" rel="noopener"<?php endif; ?>
                        style="background-color: <?php echo esc_attr($popup['cta_color']); ?>;">
                        <?php echo esc_html($popup['cta_text']); ?>
                    </a>
                </div>
            <?php endif; ?>
            <div class="hp-shortcode">
                <?php if ($shortcode) : ?><p><?php echo do_shortcode(stripslashes($shortcode)); ?></p><?php endif; ?>
            </div>
        </div>
    <?php else : ?>
        <div class="hp-designed-dialog" role="dialog" aria-labelledby="hp-design-title">
            <?php $is_preview = false; include __DIR__ . '/preset-content.php'; ?>
        </div>
    <?php endif; ?>
</div>
