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
