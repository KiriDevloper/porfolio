<?php
/*
Plugin Name: Ads Course HTML CSS JS
Version: 2.0
*/

function ads_course_banner_script() {
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        let banner = document.createElement("div");

        banner.innerHTML = `
        <div style="
            position:fixed;
            bottom:20px;
            right:20px;
            background:linear-gradient(45deg,#ff4b2b,#ff416c);
            color:white;
            padding:15px;
            border-radius:10px;
            z-index:9999;
            font-weight:bold;
            animation: glow 1s infinite alternate;
        ">
            🚀 Học HTML CSS JS ngay! <br>
            <a href="https://www.facebook.com/tri.thuc.114301/?locale=vi_VN" style="color:yellow;">Đăng ký</a>
        </div>
		
        <style>
        @keyframes glow {
            0% { box-shadow:0 0 5px #fff; }
            100% { box-shadow:0 0 20px #ff4b2b; }
        }
        </style>
        `;

        document.body.appendChild(banner);
    });
    </script>
    <?php
}

add_action('wp_footer', 'ads_course_banner_script');