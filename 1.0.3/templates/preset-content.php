<?php
// Shared by the template picker and the visitor-facing popup.
if (! defined('ABSPATH')) {
    exit;
}
?>
<div class="hp-design hp-design--<?php echo esc_attr($design); ?>">
    <?php if ($popup['image'] !== '') : ?>
        <div class="hp-design-art"><img src="<?php echo esc_url($popup['image']); ?>" alt="" loading="lazy"></div>
    <?php elseif ($design === 'workshop') : ?>
        <div class="hp-design-art hp-workshop-print" aria-hidden="true"></div>
    <?php endif; ?>

    <div class="hp-design-body">
        <h2 class="hp-popup-title"<?php if (!$is_preview) : ?> id="hp-design-title"<?php endif; ?>><?php echo esc_html($popup['title']); ?></h2>
        <p class="hp-popup-description"><?php echo esc_html($popup['message']); ?></p>
        <?php if ($design === 'coupon' && $popup['coupon_code'] !== '') : ?>
            <code class="hp-offer-code"><?php echo esc_html($popup['coupon_code']); ?></code>
        <?php endif; ?>
        <?php if ($is_preview) : ?>
            <span class="hp-design-cta" style="background-color: <?php echo esc_attr($popup['cta_color']); ?>;"><?php echo esc_html($popup['cta_text']); ?></span>
        <?php elseif ($popup['cta_text'] !== '' && $popup['cta_url'] !== '') : ?>
            <a class="hp-design-cta hp-cta-button" href="<?php echo esc_url($popup['cta_url']); ?>"
                <?php if ($popup['new_tab']) : ?>target="_blank" rel="noopener"<?php endif; ?>
                style="background-color: <?php echo esc_attr($popup['cta_color']); ?>;"><?php echo esc_html($popup['cta_text']); ?></a>
        <?php endif; ?>
        <?php if (!$is_preview && $shortcode) : ?>
            <div class="hp-shortcode"><?php echo do_shortcode(stripslashes($shortcode)); ?></div>
        <?php endif; ?>
    </div>
    <?php if ($is_preview) : ?>
        <span class="hp-design-dismiss" aria-hidden="true">&times;</span>
    <?php else : ?>
        <button class="hp-design-dismiss hp-close" type="button" aria-label="<?php esc_attr_e('Close popup', 'hello-popup'); ?>"
            style="color: <?php echo esc_attr($popup['close_color']); ?>;">&times;</button>
    <?php endif; ?>
</div>
