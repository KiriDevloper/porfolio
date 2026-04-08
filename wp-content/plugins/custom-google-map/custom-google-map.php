<?php
/*
Plugin Name: Simple Map Element
Description: Hiển thị Google Map không cần API key bằng shortcode
Version: 1.0
Author: You
*/

// Tạo shortcode [simple_map]
function smp_map_shortcode($atts) {

    $atts = shortcode_atts(array(
        'lat' => '21.0285',
        'lng' => '105.8542',
        'zoom' => '14',
        'height' => '400'
    ), $atts);

    $lat = $atts['lat'];
    $lng = $atts['lng'];
    $zoom = $atts['zoom'];
    $height = $atts['height'];

    $map = '<iframe 
        width="100%" 
        height="'.$height.'" 
        style="border:0;" 
        loading="lazy"
        src="https://www.google.com/maps?q='.$lat.','.$lng.'&z='.$zoom.'&output=embed">
    </iframe>';

    return $map;
}

add_shortcode('simple_map', 'smp_map_shortcode');