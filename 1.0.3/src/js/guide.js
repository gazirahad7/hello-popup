import { driver } from 'driver.js';
import 'driver.js/dist/driver.css';
import '../css/guide.css';

const { __ } = wp.i18n;
const start = document.getElementById('start-tour-btn');

const guide = driver({
    popoverClass: 'hp-guide',
    showProgress: true,
    disableActiveInteraction: true,
    animate: false,
    nextBtnText: __('Next', 'hello-popup'),
    prevBtnText: __('Back', 'hello-popup'),
    doneBtnText: __('Finish', 'hello-popup'),
    stageRadius: 6,
    stagePadding: 5,
    steps: [
        {
            element: '#hello_popup_title',
            popover: {
                title: __('Popup content', 'hello-popup'),
                description: __('Write your title and message. Use the optional shortcode field to embed a form.', 'hello-popup'),
            },
        },
        {
            element: '#popup_image_button',
            popover: {
                title: __('Banner image', 'hello-popup'),
                description: __('Choose an image from your media library or upload a new one.', 'hello-popup'),
            },
        },
        {
            element: '.hp-destination',
            popover: {
                title: __('Call to action', 'hello-popup'),
                description: __('Set the button text and destination URL. Select “Open link in a new tab” to keep visitors on the current page.', 'hello-popup'),
            },
        },
        {
            element: '.hp-pages',
            popover: {
                title: __('Display rules', 'hello-popup'),
                description: __('Enable the popup and select the pages where it should appear. Turn on “Open on page load” to show it automatically.', 'hello-popup'),
            },
        },
        {
            element: '#hello_popup_delay',
            popover: {
                title: __('Timing and controls', 'hello-popup'),
                description: __('Set the opening delay and how long the popup stays hidden after closing. Use the trigger class to open it from a button.', 'hello-popup'),
            },
        },
        {
            element: '#save-settings',
            popover: {
                side: 'top',
                align: 'end',
                title: __('Save settings', 'hello-popup'),
                description: __('Finish the guide, then select Save settings to apply your changes.', 'hello-popup'),
            },
        },
    ],
    onDestroyStarted: () => {
        const target = guide.getActiveElement();
        const focusTarget = target?.id === 'save-settings' ? target : start;
        guide.destroy();
        focusTarget?.focus({ preventScroll: true });
    },
});

start?.addEventListener('click', () => guide.drive());

if (start && new URLSearchParams(window.location.search).get('guide') === '1') {
    window.addEventListener('load', () => {
        if (!guide.isActive()) guide.drive();
    });
}
