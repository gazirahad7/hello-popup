<?php
if (! defined('ABSPATH')) {
    exit;
}
?>
<div class="hp-template-card">
    <div class="hp-template-stage hp-stage--<?php echo esc_attr($hello_popup_design); ?>" aria-hidden="true">
        <div class="hp-template-mini">
            <?php $hello_popup_is_preview = true; include __DIR__ . '/preset-content.php'; ?>
        </div>
    </div>
    <button type="button" class="hp-template-select" data-design="<?php echo esc_attr($hello_popup_design); ?>"
        data-defaults="<?php echo esc_attr(wp_json_encode($hello_popup_content)); ?>"
        aria-pressed="<?php echo $hello_popup_selected_design === $hello_popup_design ? 'true' : 'false'; ?>">
        <span><?php echo esc_html($hello_popup_content['name']); ?></span>
        <span class="hp-choice-use"><?php esc_html_e('Use template', 'hello-popup'); ?></span>
        <span class="hp-choice-selected"><?php esc_html_e('Selected', 'hello-popup'); ?></span>
    </button>
</div>
