<?php
/**
 * Shortcode to Render Testimonial Slider
 */

if ( ! class_exists( 'Ismail_Testimonial_Shortcode' ) ) {
    class Ismail_Testimonial_Shortcode {

        public function __construct() {
            add_shortcode( 'ismail_testimonial', array( $this, 'render_slider' ) );
        }

        public function render_slider( $atts ) {
            // শর্টকোড অ্যাট্রিবিউটস (ভবিষ্যতে স্লাইডার সংখ্যা নিয়ন্ত্রণের জন্য)
            $atts = shortcode_atts( array(
                'posts_per_page' => -1,
            ), $atts );

            // কাস্টম পোস্ট টাইপ কুয়েরি
            $query = new WP_Query( array(
                'post_type'      => 'testimonial',
                'posts_per_page' => $atts['posts_per_page'],
                'post_status'    => 'publish',
            ) );

            if ( ! $query->have_posts() ) {
                return '<p>' . __( 'No testimonials found.', 'ismail-testimonial-slider' ) . '</p>';
            }

            // ড্যাশবোর্ড সেটিংস থেকে ডেটা আনা
            $primary_color = get_option( 'its_primary_color', '#0073aa' );

            ob_start();
            ?>
            <div class="ismail-testimonial-wrapper" style="border-top: 3px solid <?php echo esc_attr($primary_color); ?>;">
                <div class="testimonial-slider-init">
                    <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                        <div class="testimonial-item">
                            <div class="testimonial-content">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="client-image">
                                        <?php the_post_thumbnail( 'thumbnail' ); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="client-quote">
                                    <?php the_content(); ?>
                                </div>
                                
                                <h4 class="client-name" style="color: <?php echo esc_attr($primary_color); ?>;">
                                    <?php the_title(); ?>
                                </h4>
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }
}

new Ismail_Testimonial_Shortcode();