<?php

if (!defined('ABSPATH')) {
    exit;
}

class Image_Generator {

    public function create_placeholder_image($width, $height, $bg_color, $text_color, $format, $custom_text = '') {
        if (!extension_loaded('gd')) {
            return false;
        }

        $image = imagecreatetruecolor($width, $height);

        $bg_rgb = $this->hex_to_rgb($bg_color);
        $text_rgb = $this->hex_to_rgb($text_color);

        $bg = imagecolorallocate($image, $bg_rgb[0], $bg_rgb[1], $bg_rgb[2]);
        $text_color_resource = imagecolorallocate($image, $text_rgb[0], $text_rgb[1], $text_rgb[2]);

        imagefill($image, 0, 0, $bg);

        $options = get_option('image_mockup_maker_options', array());
        $show_dimensions = $options['show_dimensions'] ?? true;

        if ($show_dimensions || !empty($custom_text)) {
            $text = !empty($custom_text) ? $custom_text : $width . ' x ' . $height;

            $font_size = min($width, $height) / 8;
            $font_size = max(12, min(36, $font_size));

            $font_path = $this->get_font_path();

            if ($font_path && function_exists('imagettftext')) {
                $text_box = @imagettfbbox($font_size, 0, $font_path, $text);

                if ($text_box !== false) {
                    $text_width = $text_box[4] - $text_box[0];
                    $text_height = $text_box[1] - $text_box[7];

                    $x = ($width - $text_width) / 2;
                    $y = ($height - $text_height) / 2 + $text_height;

                    @imagettftext($image, $font_size, 0, $x, $y, $text_color_resource, $font_path, $text);
                } else {
                    $this->render_builtin_text($image, $text, $width, $height, $text_color_resource);
                }
            } else {
                $this->render_builtin_text($image, $text, $width, $height, $text_color_resource);
            }
        }

        ob_start();

        switch ($format) {
            case 'jpg':
            case 'jpeg':
                imagejpeg($image, null, 90);
                break;
            case 'gif':
                imagegif($image);
                break;
            default:
                imagepng($image);
                break;
        }

        $image_data = ob_get_contents();
        ob_end_clean();

        imagedestroy($image);

        return $image_data;
    }

    private function render_builtin_text($image, $text, $width, $height, $text_color_resource) {
        $font_size = min($width, $height) > 200 ? 5 : 3;
        $char_width = imagefontwidth($font_size);
        $char_height = imagefontheight($font_size);

        $text_width = strlen($text) * $char_width;
        $text_height = $char_height;

        $x = ($width - $text_width) / 2;
        $y = ($height - $text_height) / 2;

        imagestring($image, $font_size, $x, $y, $text, $text_color_resource);
    }

    private function get_font_path() {
        $font_paths = array(
            IMAGE_MOCKUP_MAKER_PLUGIN_PATH . 'assets/fonts/OpenSans-VariableFont_wdth,wght.ttf',
            IMAGE_MOCKUP_MAKER_PLUGIN_PATH . 'assets/fonts/arial.ttf',
            get_template_directory() . '/assets/fonts/inter/Inter-VariableFont_slnt,wght.ttf',
            get_stylesheet_directory() . '/assets/fonts/inter/Inter-VariableFont_slnt,wght.ttf'
        );

        foreach ($font_paths as $font_path) {
            if (file_exists($font_path)) {
                return $font_path;
            }
        }

        return null;
    }

    private function hex_to_rgb($hex) {
        $hex = ltrim($hex, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        return array(
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2))
        );
    }

    public function validate_dimensions($value) {
        return preg_match('/^[0-9]+x[0-9]+$/', $value);
    }

    public function validate_color($value) {
        return preg_match('/^[0-9a-fA-F]{3}$|^[0-9a-fA-F]{6}$/', $value);
    }

    public function validate_format($value) {
        return in_array($value, array('png', 'jpg', 'jpeg', 'gif'));
    }
}