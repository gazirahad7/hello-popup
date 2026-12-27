<?php
if (! defined('ABSPATH')) {
    exit;
}
?>
<div class="hp-template-card">
    <div class="hp-template-stage hp-stage--<?php echo esc_attr($design); ?>" aria-hidden="true">
        <div class="hp-template-mini">
            <?php $is_preview = true; include __DIR__ . '/preset-content.php'; ?>
        </div>
    </div>
    <button type="button" class="hp-template-select" data-design="<?php echo esc_attr($design); ?>"
        data-defaults="<?php echo esc_attr(wp_json_encode($popup)); ?>"
        aria-pressed="<?php echo $selected_design === $design ? 'true' : 'false'; ?>">
        <span><?php echo esc_html($popup['name']); ?></span>
        <span class="hp-choice-use"><?php esc_html_e('Use template', 'hello-popup'); ?></span>
        <span class="hp-choice-selected"><?php esc_html_e('Selected', 'hello-popup'); ?></span>
    </button>
</div>
