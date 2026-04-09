<?php
/**
 * Enqueue Scripts and Styles
 */

if ( ! class_exists( 'Ismail_Testimonial_Scripts' ) ) {
    class Ismail_Testimonial_Scripts {

        public function __construct() {
            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_scripts' ) );
        }

        public function enqueue_frontend_scripts() {
            // Slick Slider CSS (CDN ব্যবহার করা হয়েছে সহজে করার জন্য)
            wp_enqueue_style( 'slick-css', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css' );
            wp_enqueue_style( 'slick-theme', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css' );
            
            // আমাদের কাস্টম CSS (assets/css/public-style.css)
            wp_enqueue_style( 'its-public-style', ITS_PLUGIN_URL . 'assets/css/public-style.css' );

            // Slick Slider JS
            wp_enqueue_script( 'slick-js', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js', array( 'jquery' ), '1.8.1', true );

            // আমাদের কastsম স্লাইডার ইনিশিয়ালাইজেশন স্ক্রিপ্ট
            wp_enqueue_script( 'its-public-script', ITS_PLUGIN_URL . 'assets/js/public-script.js', array( 'jquery', 'slick-js' ), '1.0.0', true );

            // ড্যাশবোর্ডের সেটিংস জাভাস্ক্রিপ্টে পাঠানো
            wp_localize_script( 'its-public-script', 'its_settings', array(
                'speed'    => get_option( 'its_slider_speed', '3000' ),
                'autoplay' => get_option( 'its_autoplay' ) ? true : false,
                'dots'     => get_option( 'its_show_dots' ) ? true : false,
                'arrows'   => get_option( 'its_show_arrows' ) ? true : false,
            ) );
        }
    }
}

new Ismail_Testimonial_Scripts();