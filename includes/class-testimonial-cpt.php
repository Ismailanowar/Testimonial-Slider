<?php
/**
 * Register Custom Post Type for Testimonials
 */

if ( ! class_exists( 'Ismail_Testimonial_CPT' ) ) {
    class Ismail_Testimonial_CPT {

        public function __construct() {
            // পোস্ট টাইপ রেজিস্টার করার জন্য অ্যাকশন হুক
            add_action( 'init', array( $this, 'register_testimonial_post_type' ) );
        }

        public function register_testimonial_post_type() {
            $labels = array(
                'name'               => _x( 'Testimonials', 'Post Type General Name', 'ismail-testimonial-slider' ),
                'singular_name'      => _x( 'Testimonial', 'Post Type Singular Name', 'ismail-testimonial-slider' ),
                'menu_name'          => __( 'Testimonial Slider', 'ismail-testimonial-slider' ),
                'add_new'            => __( 'Add New Testimonial', 'ismail-testimonial-slider' ),
                'add_new_item'       => __( 'Add New Testimonial', 'ismail-testimonial-slider' ),
                'edit_item'          => __( 'Edit Testimonial', 'ismail-testimonial-slider' ),
                'new_item'           => __( 'New Testimonial', 'ismail-testimonial-slider' ),
                'view_item'          => __( 'View Testimonial', 'ismail-testimonial-slider' ),
                'search_items'       => __( 'Search Testimonials', 'ismail-testimonial-slider' ),
                'not_found'          => __( 'No testimonials found', 'ismail-testimonial-slider' ),
                'all_items'          => __( 'All Testimonials', 'ismail-testimonial-slider' ),
            );

            $args = array(
                'label'               => __( 'Testimonials', 'ismail-testimonial-slider' ),
                'labels'              => $labels,
                'supports'            => array( 'title', 'editor', 'thumbnail' ), // টাইটেল, কন্টেন্ট এবং ছবির জন্য
                'public'              => true,
                'show_ui'             => true,
                'show_in_menu'        => true,
                'menu_position'       => 5,
                'menu_icon'           => 'dashicons-format-quote', // ড্যাশবোর্ড আইকন
                'can_export'          => true,
                'has_archive'         => false,
                'exclude_from_search' => true,
                'publicly_queryable'  => true,
                'capability_type'     => 'post',
                'show_in_rest'        => true, // ব্লক এডিটর বা গুটেনবার্গ সাপোর্ট করবে
            );

            register_post_type( 'testimonial', $args );
        }
    }
}

// ক্লাসটি ইনিশিয়েট করা
new Ismail_Testimonial_CPT();