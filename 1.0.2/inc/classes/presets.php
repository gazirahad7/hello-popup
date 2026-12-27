<?php
namespace HELLOPOPUP\Inc\Classes;

if (! defined('ABSPATH')) {
    exit;
}

class Presets
{
    public static function all()
    {
        return [
            'collection' => [
                'name'        => __('New arrivals', 'hello-popup'),
                'title'       => __('The Sunday collection', 'hello-popup'),
                'message'     => __('Hand-thrown ceramics and soft linen for the everyday table. Discover the latest pieces from our studio.', 'hello-popup'),
                'cta_text'    => __('Explore the collection', 'hello-popup'),
                'cta_color'   => '#703e2b',
                'image'       => HELLO_POPUP_URL . '/src/images/collection-still-life.jpg',
            ],
            'workshop' => [
                'name'        => __('Workshop invitation', 'hello-popup'),
                'title'       => __('A seat at the studio', 'hello-popup'),
                'message'     => __('Join a small-group pottery workshop. See the upcoming dates and reserve a place at the wheel.', 'hello-popup'),
                'cta_text'    => __('See workshop dates', 'hello-popup'),
                'cta_color'   => '#364e92',
                'image'       => '',
            ],
            'coupon' => [
                'name'        => __('Welcome offer', 'hello-popup'),
                'title'       => __('Take 10% off your first order', 'hello-popup'),
                'message'     => __('A little welcome gift. Enter the code below at checkout to redeem your discount.', 'hello-popup'),
                'cta_text'    => __('Start shopping', 'hello-popup'),
                'cta_color'   => '#215946',
                'image'       => '',
                'coupon_code' => 'WELCOME10',
            ],
            'newsletter' => [
                'name'        => __('Newsletter invitation', 'hello-popup'),
                'title'       => __('Letters from the studio', 'hello-popup'),
                'message'     => __('Once a month, we share a work in progress, a tip from the studio and a few things worth reading.', 'hello-popup'),
                'cta_text'    => __('Join the mailing list', 'hello-popup'),
                'cta_color'   => '#873d48',
                'image'       => '',
            ],
            'field-guide' => [
                'name'        => __('Downloadable guide', 'hello-popup'),
                'title'       => __('The weekend trail guide', 'hello-popup'),
                'message'     => __('Pack for a day on the trail with a field guide to route planning, layers and the essentials to bring.', 'hello-popup'),
                'cta_text'    => __('Get the guide', 'hello-popup'),
                'cta_color'   => '#285047',
                'image'       => HELLO_POPUP_URL . '/src/images/trail-guide.jpg',
            ],
            'feedback' => [
                'name'        => __('Feedback survey', 'hello-popup'),
                'title'       => __('How was your visit?', 'hello-popup'),
                'message'     => __('What worked well? What was hard to find? Your feedback helps us decide what to improve next.', 'hello-popup'),
                'cta_text'    => __('Share feedback', 'hello-popup'),
                'cta_color'   => '#583789',
                'image'       => '',
            ],
        ];
    }

    public static function sanitize($value)
    {
        return is_string($value) && isset(self::all()[$value]) ? $value : 'classic';
    }
}
