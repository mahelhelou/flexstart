<?php

add_action('wp_enqueue_scripts', 'flexstart_enqueue_scripts');
function flexstart_enqueue_scripts()
{
    // ===== Google Fonts =====
    wp_enqueue_style(
        'flexstart-google-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Nunito:wght@200;300;400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    // ===== Vendor CSS =====
    wp_enqueue_style('flexstart-bootstrap', get_template_directory_uri() . '/assets/vendor/bootstrap/css/bootstrap.min.css');
    wp_enqueue_style('flexstart-bootstrap-icons', get_template_directory_uri() . '/assets/vendor/bootstrap-icons/bootstrap-icons.css');
    wp_enqueue_style('flexstart-aos', get_template_directory_uri() . '/assets/vendor/aos/aos.css');
    wp_enqueue_style('flexstart-glightbox', get_template_directory_uri() . '/assets/vendor/glightbox/css/glightbox.min.css');
    wp_enqueue_style('flexstart-swiper', get_template_directory_uri() . '/assets/vendor/swiper/swiper-bundle.min.css');

    // ===== Main CSS =====
    wp_enqueue_style('flexstart-main', get_template_directory_uri() . '/assets/css/main.css');
    wp_enqueue_style('flexstart-style', get_stylesheet_uri()); // style.css
}

// Load JS in footer
add_action('wp_footer', 'flexstart_enqueue_scripts_footer');
function flexstart_enqueue_scripts_footer()
{
    // ===== Vendor JS =====
    wp_enqueue_script('flexstart-bootstrap-bundle', get_template_directory_uri() . '/assets/vendor/bootstrap/js/bootstrap.bundle.min.js', array('jquery'), null, true);
    wp_enqueue_script('flexstart-validate', get_template_directory_uri() . '/assets/vendor/php-email-form/validate.js', array(), null, true);
    wp_enqueue_script('flexstart-aos', get_template_directory_uri() . '/assets/vendor/aos/aos.js', array(), null, true);
    wp_enqueue_script('flexstart-glightbox', get_template_directory_uri() . '/assets/vendor/glightbox/js/glightbox.min.js', array(), null, true);
    wp_enqueue_script('flexstart-purecounter', get_template_directory_uri() . '/assets/vendor/purecounter/purecounter_vanilla.js', array(), null, true);
    wp_enqueue_script('flexstart-imagesloaded', get_template_directory_uri() . '/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js', array(), null, true);
    wp_enqueue_script('flexstart-isotope', get_template_directory_uri() . '/assets/vendor/isotope-layout/isotope.pkgd.min.js', array(), null, true);
    wp_enqueue_script('flexstart-swiper', get_template_directory_uri() . '/assets/vendor/swiper/swiper-bundle.min.js', array(), null, true);

    // ===== Main JS =====
    wp_enqueue_script('flexstart-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), null, true);
}
