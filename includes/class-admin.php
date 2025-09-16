<?php

if (!defined('ABSPATH')) {
    exit;
}

class Image_Mockup_Maker_Admin {

    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'admin_init'));
    }

    public function add_admin_menu() {
        add_options_page(
            'Image Mockup Maker Settings',
            'Image Mockup Maker',
            'manage_options',
            'image-mockup-maker',
            array($this, 'admin_page')
        );
    }

    public function admin_init() {
        register_setting('image_mockup_maker_options', 'image_mockup_maker_options', array($this, 'sanitize_options'));

        add_settings_section(
            'image_mockup_maker_main',
            'Main Settings',
            array($this, 'main_section_callback'),
            'image-mockup-maker'
        );

        add_settings_field(
            'default_width',
            'Default Width',
            array($this, 'number_field_callback'),
            'image-mockup-maker',
            'image_mockup_maker_main',
            array('field' => 'default_width', 'description' => 'Default width for placeholders when not specified')
        );

        add_settings_field(
            'default_height',
            'Default Height',
            array($this, 'number_field_callback'),
            'image-mockup-maker',
            'image_mockup_maker_main',
            array('field' => 'default_height', 'description' => 'Default height for placeholders when not specified')
        );

        add_settings_field(
            'default_background_color',
            'Default Background Color',
            array($this, 'color_field_callback'),
            'image-mockup-maker',
            'image_mockup_maker_main',
            array('field' => 'default_background_color', 'description' => 'Default background color (hex without #)')
        );

        add_settings_field(
            'default_text_color',
            'Default Text Color',
            array($this, 'color_field_callback'),
            'image-mockup-maker',
            'image_mockup_maker_main',
            array('field' => 'default_text_color', 'description' => 'Default text color (hex without #)')
        );

        add_settings_field(
            'show_dimensions',
            'Show Dimensions',
            array($this, 'checkbox_field_callback'),
            'image-mockup-maker',
            'image_mockup_maker_main',
            array('field' => 'show_dimensions', 'description' => 'Show dimensions text on placeholder images')
        );

        add_settings_field(
            'max_width',
            'Maximum Width',
            array($this, 'number_field_callback'),
            'image-mockup-maker',
            'image_mockup_maker_main',
            array('field' => 'max_width', 'description' => 'Maximum allowed width for generated images')
        );

        add_settings_field(
            'max_height',
            'Maximum Height',
            array($this, 'number_field_callback'),
            'image-mockup-maker',
            'image_mockup_maker_main',
            array('field' => 'max_height', 'description' => 'Maximum allowed height for generated images')
        );
    }

    public function main_section_callback() {
        echo '<p>Configure the default settings for your image placeholders.</p>';
    }

    public function number_field_callback($args) {
        $options = get_option('image_mockup_maker_options');
        $value = $options[$args['field']] ?? '';
        echo '<input type="number" name="image_mockup_maker_options[' . esc_attr($args['field']) . ']" value="' . esc_attr($value) . '" min="1" />';
        if (isset($args['description'])) {
            echo '<p class="description">' . esc_html($args['description']) . '</p>';
        }
    }

    public function color_field_callback($args) {
        $options = get_option('image_mockup_maker_options');
        $value = $options[$args['field']] ?? '';
        echo '<input type="text" name="image_mockup_maker_options[' . esc_attr($args['field']) . ']" value="' . esc_attr($value) . '" pattern="^[0-9a-fA-F]{6}$" />';
        if (isset($args['description'])) {
            echo '<p class="description">' . esc_html($args['description']) . '</p>';
        }
    }

    public function checkbox_field_callback($args) {
        $options = get_option('image_mockup_maker_options');
        $value = isset($options[$args['field']]) ? $options[$args['field']] : false;
        echo '<input type="checkbox" name="image_mockup_maker_options[' . esc_attr($args['field']) . ']" value="1" ' . checked(1, $value, false) . ' />';
        if (isset($args['description'])) {
            echo '<p class="description">' . esc_html($args['description']) . '</p>';
        }
    }

    public function sanitize_options($input) {
        $sanitized = array();

        if (isset($input['default_width'])) {
            $sanitized['default_width'] = absint($input['default_width']);
        }

        if (isset($input['default_height'])) {
            $sanitized['default_height'] = absint($input['default_height']);
        }

        if (isset($input['default_background_color'])) {
            $sanitized['default_background_color'] = sanitize_hex_color_no_hash($input['default_background_color']);
        }

        if (isset($input['default_text_color'])) {
            $sanitized['default_text_color'] = sanitize_hex_color_no_hash($input['default_text_color']);
        }

        if (isset($input['show_dimensions'])) {
            $sanitized['show_dimensions'] = (bool) $input['show_dimensions'];
        }

        if (isset($input['max_width'])) {
            $sanitized['max_width'] = absint($input['max_width']);
        }

        if (isset($input['max_height'])) {
            $sanitized['max_height'] = absint($input['max_height']);
        }

        return $sanitized;
    }

    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>Image Mockup Maker Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('image_mockup_maker_options');
                do_settings_sections('image-mockup-maker');
                submit_button();
                ?>
            </form>

            <div class="card">
                <h2>Usage Examples</h2>
                <h3>Shortcode Usage:</h3>
                <code>[placeholder size="400x300"]</code><br>
                <code>[placeholder width="500" height="200" bg="ff0000" color="ffffff"]</code><br>
                <code>[placeholder size="300" text="Custom Text" format="jpg"]</code>

                <h3>Direct URL Usage:</h3>
                <code><?php echo esc_url(rest_url('image-mockup-maker/v1/generate/400x300')); ?></code><br>
                <code><?php echo esc_url(rest_url('image-mockup-maker/v1/generate/500x200?bg=ff0000&color=ffffff')); ?></code>
            </div>
        </div>
        <?php
    }
}