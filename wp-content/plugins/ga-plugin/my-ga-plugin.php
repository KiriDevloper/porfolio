<?php
/*
Plugin Name: My Google Analytics
Version: 1.1
*/

function add_ga_code() {
    ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3D2QJ2NV5J"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-3D2QJ2NV5J');
    </script>
    <?php
}
add_action('wp_head', 'add_ga_code');