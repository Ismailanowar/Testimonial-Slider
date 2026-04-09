<?php
/**
 * Plugin Name:       Ismail Testimonial Slider
 * Plugin URI:        https://yourportfolio.com/testimonial-slider
 * Description:       A professional, responsive testimonial slider using Slick Slider and OOP.
 * Version:           1.0.0
 * Author:            Md. Ismail Hossain
 * Author URI:        https://yourportfolio.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ismail-testimonial-slider
 * Domain Path:       /languages
 */

// সরাসরি অ্যাক্সেস বন্ধ করার জন্য (Security)
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// প্লাগিন পাথ এবং ইউআরএল ডিফাইন করা (সহজ ব্যবহারের জন্য)
define( 'ITS_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'ITS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
require_once ITS_PLUGIN_PATH . 'includes/class-testimonial-shortcode.php';
require_once ITS_PLUGIN_PATH . 'includes/class-testimonial-scripts.php';

/**
 * আপনার প্লাগিনের মূল কোড এখান থেকে শুরু হবে।
 */
// ফাইল পাথ চেক করে ইনক্লুড করুন
require_once ITS_PLUGIN_PATH . 'includes/class-testimonial-cpt.php';
require_once ITS_PLUGIN_PATH . 'includes/class-testimonial-settings.php';