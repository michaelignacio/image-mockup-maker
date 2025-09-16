<?php

if (!defined('ABSPATH')) {
    exit;
}

require_once IMAGE_MOCKUP_MAKER_PLUGIN_PATH . 'includes/class-image-generator.php';
require_once IMAGE_MOCKUP_MAKER_PLUGIN_PATH . 'includes/class-rest-api.php';
require_once IMAGE_MOCKUP_MAKER_PLUGIN_PATH . 'includes/class-admin.php';

class Image_Mockup_Maker {

    private static $instance = null;
    private $rest_api;
    private $admin;
    private $image_generator;

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('init', array($this, 'init'));
    }

    public function init() {
        $this->image_generator = new Image_Generator();
        $this->rest_api = new Image_Mockup_Maker_REST_API();

        add_shortcode('placeholder', array($this, 'placeholder_shortcode'));

        if (is_admin()) {
            $this->admin = new Image_Mockup_Maker_Admin();
        }
    }

    public function placeholder_shortcode($atts) {
        $atts = shortcode_atts(array(
            'width' => '',
            'height' => '',
            'size' => '',
            'bg' => '',
            'color' => '',
            'text' => '',
            'format' => 'png',
            'alt' => 'Placeholder image',
            'class' => ''
        ), $atts, 'placeholder');

        if (!empty($atts['size'])) {
            if (strpos($atts['size'], 'x') !== false) {
                list($atts['width'], $atts['height']) = explode('x', $atts['size']);
            } else {
                $atts['width'] = $atts['height'] = $atts['size'];
            }
        }

        $options = get_option('image_mockup_maker_options', array());

        $width = !empty($atts['width']) ? intval($atts['width']) : ($options['default_width'] ?? 300);
        $height = !empty($atts['height']) ? intval($atts['height']) : ($options['default_height'] ?? 200);

        $url = $this->generate_placeholder_url($width, $height, $atts);

        $class = !empty($atts['class']) ? ' class="' . esc_attr($atts['class']) . '"' : '';

        return sprintf(
            '<img src="%s" width="%d" height="%d" alt="%s"%s />',
            esc_url($url),
            $width,
            $height,
            esc_attr($atts['alt']),
            $class
        );
    }

    private function generate_placeholder_url($width, $height, $params = array()) {
        $args = array_filter(array(
            'bg' => $params['bg'] ?? '',
            'color' => $params['color'] ?? '',
            'format' => $params['format'] ?? 'png',
            'text' => $params['text'] ?? ''
        ));

        $url = rest_url('image-mockup-maker/v1/generate/' . $width . 'x' . $height);

        if (!empty($args)) {
            $url = add_query_arg($args, $url);
        }

        return $url;
    }

    public static function activate() {
        $default_options = array(
            'default_width' => 300,
            'default_height' => 200,
            'default_background_color' => 'cccccc',
            'default_text_color' => '333333',
            'default_format' => 'png',
            'show_dimensions' => true,
            'max_width' => 8000,
            'max_height' => 8000
        );

        add_option('image_mockup_maker_options', $default_options);

        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }
}