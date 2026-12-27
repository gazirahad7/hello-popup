<?php
// Shared by the template picker and the visitor-facing popup.
if (! defined('ABSPATH')) {
    exit;
}
?>
<div class="hp-design hp-design--<?php echo esc_attr($hello_popup_design); ?>">
    <?php if ($hello_popup_content['image'] !== '') : ?>
        <div class="hp-design-art"><img src="<?php echo esc_url($hello_popup_content['image']); ?>" alt="" loading="lazy"></div>
    <?php elseif ($hello_popup_design === 'workshop') : ?>
        <div class="hp-design-art hp-workshop-print" aria-hidden="true"></div>
    <?php endif; ?>

    <div class="hp-design-body">
        <h2 class="hp-popup-title"<?php if (!$hello_popup_is_preview) : ?> id="hp-design-title"<?php endif; ?>><?php echo esc_html($hello_popup_content['title']); ?></h2>
        <p class="hp-popup-description"><?php echo esc_html($hello_popup_content['message']); ?></p>
        <?php if ($hello_popup_design === 'coupon' && $hello_popup_content['coupon_code'] !== '') : ?>
            <code class="hp-offer-code"><?php echo esc_html($hello_popup_content['coupon_code']); ?></code>
        <?php endif; ?>
        <?php if ($hello_popup_is_preview) : ?>
            <span class="hp-design-cta" style="background-color: <?php echo esc_attr($hello_popup_content['cta_color']); ?>;"><?php echo esc_html($hello_popup_content['cta_text']); ?></span>
        <?php elseif ($hello_popup_content['cta_text'] !== '' && $hello_popup_content['cta_url'] !== '') : ?>
            <a class="hp-design-cta hp-cta-button" href="<?php echo esc_url($hello_popup_content['cta_url']); ?>"
                <?php if ($hello_popup_content['new_tab']) : ?>target="_blank" rel="noopener"<?php endif; ?>
                style="background-color: <?php echo esc_attr($hello_popup_content['cta_color']); ?>;"><?php echo esc_html($hello_popup_content['cta_text']); ?></a>
        <?php endif; ?>
        <?php if (!$hello_popup_is_preview && $hello_popup_shortcode) : ?>
            <div class="hp-shortcode"><?php echo do_shortcode(stripslashes($hello_popup_shortcode)); ?></div>
        <?php endif; ?>
    </div>
    <?php if ($hello_popup_is_preview) : ?>
        <span class="hp-design-dismiss" aria-hidden="true">&times;</span>
    <?php else : ?>
        <button class="hp-design-dismiss hp-close" type="button" aria-label="<?php esc_attr_e('Close popup', 'hello-popup'); ?>"
            style="color: <?php echo esc_attr($hello_popup_content['close_color']); ?>;">&times;</button>
    <?php endif; ?>
</div>
