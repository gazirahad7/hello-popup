import '../css/presets.css';
import '../css/admin.css';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('hello-popup-settings-form');
    if (!form) return;

    const { ajax_url, editor, messages } = window.HelloPopupAdminData;
    const save = document.getElementById('save-settings');
    const status = document.getElementById('hello-popup-settings-message');
    const css = form.elements.hello_popup_custom_css;
    const codeMirror = editor && wp.codeEditor.initialize(css, editor).codemirror;
    let revision = 0;

    function setStatus(state, message = messages[state]) {
        status.dataset.state = state;
        status.textContent = message;
    }

    function markChanged() {
        revision++;
        setStatus('unsaved');
    }

    form.addEventListener('input', markChanged);
    if (codeMirror) codeMirror.on('change', markChanged);

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (save.disabled) return;
        if (codeMirror) codeMirror.save();
        const submittedRevision = revision;
        const data = new FormData(form);
        save.disabled = true;
        setStatus('saving');

        try {
            const response = await fetch(ajax_url, { method: 'POST', body: data });
            const result = await response.json();
            if (!response.ok || !result.success) {
                setStatus('error', result?.data?.message || messages.failed);
                return;
            }
            setStatus(revision === submittedRevision ? 'saved' : 'unsaved');
            if (!data.has('hello_popup_auto_show')) {
                try { localStorage.removeItem('helloPopupClosedAt'); } catch { /* Storage may be disabled. */ }
            }
        } catch {
            setStatus('error', messages.failed);
        } finally {
            save.disabled = false;
        }
    });

    const select = document.getElementById('popup_image_button');
    const remove = document.getElementById('popup_image_remove');
    const preview = document.getElementById('popup_image_preview');
    const image = form.elements.hello_popup_image;
    let frame;

    function setImage(url) {
        image.value = url;
        preview.hidden = remove.hidden = !url;
        if (url) preview.src = url;
        else preview.removeAttribute('src');
        select.textContent = url ? messages.change : messages.select;
        markChanged();
    }

    const picker = document.getElementById('hp-template-picker');
    const layoutName = document.getElementById('hp-layout-name');
    document.getElementById('hp-browse-templates').addEventListener('click', () => picker.showModal());
    document.getElementById('hp-picker-close').addEventListener('click', () => picker.close());

    const choices = form.querySelectorAll('[data-design]');
    const selectedDesign = form.elements.hello_popup_preset;
    const couponField = form.querySelector('.hp-coupon-field');
    const previewButton = document.getElementById('hp-preview-open');
    const dialog = document.querySelector('.hp-preview-dialog');

    previewButton.addEventListener('click', () => {
        const selected = picker.querySelector('.hp-template-select[aria-pressed="true"]');
        const sample = selected.closest('.hp-template-card').querySelector('.hp-design').cloneNode(true);
        const fields = form.elements;
        sample.querySelector('.hp-popup-title').textContent = fields.hello_popup_title.value;
        sample.querySelector('.hp-popup-description').textContent = fields.hello_popup_message.value;
        sample.querySelector('.hp-design-dismiss').remove();
        const cta = sample.querySelector('.hp-design-cta');
        cta.textContent = fields.hello_popup_cta_text.value;
        cta.style.backgroundColor = fields.hello_popup_cta_color.value;
        cta.hidden = !cta.textContent.trim() || !fields.hello_popup_cta_url.value.trim();

        const code = sample.querySelector('.hp-offer-code');
        if (code) {
            code.textContent = fields.hello_popup_coupon_code.value;
            code.hidden = !code.textContent.trim();
        }
        if (image.value) {
            const art = document.createElement('div');
            art.className = 'hp-design-art';
            const photo = document.createElement('img');
            photo.alt = '';
            photo.src = image.value;
            art.append(photo);
            sample.querySelector('.hp-design-art')?.remove();
            sample.prepend(art);
        } else {
            sample.querySelector('.hp-design-art:not(.hp-workshop-print)')?.remove();
        }
        dialog.querySelector('.hp-designed-dialog').replaceChildren(sample);
        dialog.querySelector('.hp-preview-close').style.color = fields.hello_popup_close_btn_color.value;
        dialog.querySelector('.hp-preview-note').hidden = !fields.hello_popup_shortcode.value.trim();
        dialog.showModal();
    });
    dialog.querySelector('.hp-preview-close').addEventListener('click', () => dialog.close());


    for (const choice of choices) {
        choice.addEventListener('click', () => {
            if (picker.open) picker.close();
            const design = choice.dataset.design;
            if (selectedDesign.value === design) return;

            selectedDesign.value = design;
            for (const item of choices) {
                item.setAttribute('aria-pressed', String(item.dataset.design === design));
            }
            couponField.hidden = design !== 'coupon';
            previewButton.hidden = design === 'classic';
            if (design === 'classic') {
                layoutName.textContent = choice.textContent.trim();
                markChanged();
                return;
            }

            const preset = JSON.parse(choice.dataset.defaults);
            layoutName.textContent = preset.name;
            for (const key of ['title', 'message', 'cta_text', 'cta_color']) {
                form.elements['hello_popup_' + key].value = preset[key];
            }
            if (design === 'coupon') form.elements.hello_popup_coupon_code.value = preset.coupon_code;
            setImage(preset.image);
        });
    }

    select.addEventListener('click', () => {
        if (!frame) {
            frame = wp.media({
                title: messages.choose,
                button: { text: messages.use },
                library: { type: 'image' },
                multiple: false,
            });
            frame.on('select', () => setImage(frame.state().get('selection').first().get('url')));
        }
        frame.open();
    });

    remove.addEventListener('click', () => {
        setImage('');
        select.focus();
    });

    const copy = document.getElementById('copy_trigger_class_btn');
    const trigger = document.getElementById('popup_trigger_class');
    const copyLabel = copy.textContent;
    let copyTimer;

    copy.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(trigger.value);
        } catch {
            trigger.select();
            if (!document.execCommand('copy')) return;
        }
        clearTimeout(copyTimer);
        copy.textContent = messages.copied;
        copyTimer = setTimeout(() => { copy.textContent = copyLabel; }, 1500);
    });
});
