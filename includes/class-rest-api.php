<?php

if (!defined('ABSPATH')) {
    exit;
}

class Image_Mockup_Maker_REST_API {

    private $image_generator;

    public function __construct() {
        $this->image_generator = new Image_Generator();
        add_action('rest_api_init', array($this, 'register_routes'));
    }

    public function register_routes() {
        register_rest_route('image-mockup-maker/v1', '/generate/(?P<dimensions>[0-9x]+)', array(
            'methods' => 'GET',
            'callback' => array($this, 'generate_placeholder'),
            'permission_callback' => '__return_true',
            'args' => array(
                'dimensions' => array(
                    'required' => true,
                    'validate_callback' => array($this->image_generator, 'validate_dimensions')
                ),
                'bg' => array(
                    'required' => false,
                    'validate_callback' => array($this->image_generator, 'validate_color')
                ),
                'color' => array(
                    'required' => false,
                    'validate_callback' => array($this->image_generator, 'validate_color')
                ),
                'format' => array(
                    'required' => false,
                    'validate_callback' => array($this->image_generator, 'validate_format')
                ),
                'text' => array(
                    'required' => false,
                    'sanitize_callback' => 'sanitize_text_field'
                )
            )
        ));
    }

    public function generate_placeholder($request) {
        $dimensions = $request->get_param('dimensions');
        $bg_color = $request->get_param('bg') ?: 'cccccc';
        $text_color = $request->get_param('color') ?: '333333';
        $format = $request->get_param('format') ?: 'png';
        $custom_text = $request->get_param('text');

        list($width, $height) = explode('x', $dimensions);
        $width = intval($width);
        $height = intval($height);

        $options = get_option('image_mockup_maker_options', array());
        $max_width = $options['max_width'] ?? 8000;
        $max_height = $options['max_height'] ?? 8000;

        if ($width > $max_width || $height > $max_height) {
            return new WP_Error('dimensions_too_large', 'Dimensions exceed maximum allowed size', array('status' => 400));
        }

        $image_data = $this->image_generator->create_placeholder_image($width, $height, $bg_color, $text_color, $format, $custom_text);

        if (!$image_data) {
            return new WP_Error('image_generation_failed', 'Failed to generate placeholder image', array('status' => 500));
        }

        $mime_type = $format === 'jpg' ? 'image/jpeg' : 'image/' . $format;

        header('Content-Type: ' . $mime_type);
        header('Content-Length: ' . strlen($image_data));
        header('Cache-Control: public, max-age=31536000');
        header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- This is binary image data
        echo $image_data;
        exit;
    }
}