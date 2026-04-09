<?php
/**
 * Advanced Plugin Settings Menu
 */

if ( ! class_exists( 'Ismail_Testimonial_Settings' ) ) {
    class Ismail_Testimonial_Settings {

        public function __construct() {
            add_action( 'admin_menu', array( $this, 'add_settings_menu' ) );
            add_action( 'admin_init', array( $this, 'register_plugin_settings' ) );
        }

        public function add_settings_menu() {
            add_submenu_page(
                'edit.php?post_type=testimonial', 
                __( 'Slider Settings', 'ismail-testimonial-slider' ),
                __( 'Settings', 'ismail-testimonial-slider' ),
                'manage_options',
                'testimonial-settings',
                array( $this, 'settings_page_html' )
            );
        }

        public function register_plugin_settings() {
            // সেটিংসগুলো ডেটাবেসে রেজিস্টার করা
            register_setting( 'its_settings_group', 'its_slider_speed' );
            register_setting( 'its_settings_group', 'its_autoplay' );
            register_setting( 'its_settings_group', 'its_show_dots' );
            register_setting( 'its_settings_group', 'its_show_arrows' );
            register_setting( 'its_settings_group', 'its_primary_color' ); // স্লাইডারের থিম কালার
        }

        public function settings_page_html() {
            ?>
            <div class="wrap">
                <h1><span class="dashicons dashicons-admin-settings" style="font-size: 30px; width: 30px; height: 30px;"></span> <?php _e( 'Testimonial Slider Configuration', 'ismail-testimonial-slider' ); ?></h1>
                <hr>

                <form method="post" action="options.php" style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 5px; margin-top: 20px;">
                    <?php
                    settings_fields( 'its_settings_group' );
                    ?>
                    
                    <table class="form-table">
                        <tr valign="top">
                            <th scope="row"><?php _e( 'Slider Speed (ms)', 'ismail-testimonial-slider' ); ?></th>
                            <td>
                                <input type="number" name="its_slider_speed" value="<?php echo esc_attr( get_option( 'its_slider_speed', '3000' ) ); ?>" class="regular-text" />
                                <p class="description"><?php _e( 'Enter speed in milliseconds (e.g., 3000 for 3 seconds).', 'ismail-testimonial-slider' ); ?></p>
                            </td>
                        </tr>
                        
                        <tr valign="top">
                            <th scope="row"><?php _e( 'Primary Theme Color', 'ismail-testimonial-slider' ); ?></th>
                            <td>
                                <input type="color" name="its_primary_color" value="<?php echo esc_attr( get_option( 'its_primary_color', '#0073aa' ) ); ?>" />
                                <p class="description"><?php _e( 'Select the color for dots and active elements.', 'ismail-testimonial-slider' ); ?></p>
                            </td>
                        </tr>

                        <tr valign="top">
                            <th scope="row"><?php _e( 'Autoplay', 'ismail-testimonial-slider' ); ?></th>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" name="its_autoplay" value="1" <?php checked( 1, get_option( 'its_autoplay' ), true ); ?> />
                                    <?php _e( 'Enable automatic sliding', 'ismail-testimonial-slider' ); ?>
                                </label>
                            </td>
                        </tr>

                        <tr valign="top">
                            <th scope="row"><?php _e( 'Navigation Dots', 'ismail-testimonial-slider' ); ?></th>
                            <td>
                                <input type="checkbox" name="its_show_dots" value="1" <?php checked( 1, get_option( 'its_show_dots', '1' ), true ); ?> />
                                <?php _e( 'Show dots at the bottom', 'ismail-testimonial-slider' ); ?>
                            </td>
                        </tr>

                        <tr valign="top">
    			<th scope="row"><?php _e( 'Navigation Arrows', 'ismail-testimonial-slider' ); ?></th> <td>
        		<input type="checkbox" name="its_show_arrows" value="1" <?php checked( 1, get_option( 'its_show_arrows', '1' ), true ); ?> />
        		<?php _e( 'Show Prev/Next arrows', 'ismail-testimonial-slider' ); ?>
    			</td>
			</tr>
                    </table>

                    <?php submit_button( __( 'Save All Settings', 'ismail-testimonial-slider' ) ); ?>
                </form>

                <div style="margin-top: 20px; padding: 15px; background: #e7f3ff; border-left: 4px solid #2196F3;">
                    <strong><?php _e( 'Usage:', 'ismail-testimonial-slider' ); ?></strong>
                    <p><?php _e( 'Use the shortcode <code>[ismail_testimonial]</code> to display the slider on any page or post.', 'ismail-testimonial-slider' ); ?></p>
                </div>
            </div>
            <?php
        }
    }
}

new Ismail_Testimonial_Settings();