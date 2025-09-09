<?php

add_action('wp_enqueue_scripts', 'flexstart_assets');
function flexstart_assets()
{
    // Google Fonts
    wp_enqueue_style(
        'flexstart-google-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Nunito:wght@200;300;400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    // Vendor CSS
    wp_enqueue_style('flexstart-bootstrap', get_template_directory_uri() . '/assets/vendor/bootstrap/css/bootstrap.min.css');
    wp_enqueue_style('flexstart-bootstrap-icons', get_template_directory_uri() . '/assets/vendor/bootstrap-icons/bootstrap-icons.css');
    wp_enqueue_style('flexstart-aos', get_template_directory_uri() . '/assets/vendor/aos/aos.css');
    wp_enqueue_style('flexstart-glightbox', get_template_directory_uri() . '/assets/vendor/glightbox/css/glightbox.min.css');
    wp_enqueue_style('flexstart-swiper', get_template_directory_uri() . '/assets/vendor/swiper/swiper-bundle.min.css');

    // Main CSS
    wp_enqueue_style('flexstart-main', get_template_directory_uri() . '/assets/css/main.css');
    wp_enqueue_style('flexstart-style', get_stylesheet_uri()); // style.css

    // Vendor JS
    wp_enqueue_script('flexstart-bootstrap-bundle', get_template_directory_uri() . '/assets/vendor/bootstrap/js/bootstrap.bundle.min.js', array('jquery'), null, true);
    wp_enqueue_script('flexstart-validate', get_template_directory_uri() . '/assets/vendor/php-email-form/validate.js', array(), null, true);
    wp_enqueue_script('flexstart-aos', get_template_directory_uri() . '/assets/vendor/aos/aos.js', array(), null, true);
    wp_enqueue_script('flexstart-glightbox', get_template_directory_uri() . '/assets/vendor/glightbox/js/glightbox.min.js', array(), null, true);
    wp_enqueue_script('flexstart-purecounter', get_template_directory_uri() . '/assets/vendor/purecounter/purecounter_vanilla.js', array(), null, true);
    wp_enqueue_script('flexstart-imagesloaded', get_template_directory_uri() . '/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js', array(), null, true);
    wp_enqueue_script('flexstart-isotope', get_template_directory_uri() . '/assets/vendor/isotope-layout/isotope.pkgd.min.js', array(), null, true);
    wp_enqueue_script('flexstart-swiper', get_template_directory_uri() . '/assets/vendor/swiper/swiper-bundle.min.js', array(), null, true);

    // Main JS
    wp_enqueue_script('flexstart-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), null, true);
}

add_action('init', 'flexstart_post_types');
function flexstart_post_types()
{
    // Service post type
    register_post_type('service', [
      'show_in_rest'    => true,
      'supports'        => [ 'title', 'editor', 'thumbnail' ],
      'public'          => true,
      'taxonomies'      => [ 'category' ],
      'labels'          => [
        'name'          => __('Services'),
        'add_new_item'  => __('Add New Service'),
        'edit_item'     => __('Edit Service'),
        'all_items'     => __('All Services'),
        'singular_name' => __('Service'),
        'view_item'     => __('View Service')
      ],
      'menu_icon'       => 'dashicons-hammer'
    ]);

    // Portfolio post type
    register_post_type('portfolio', [
      'show_in_rest'    => true,
      'supports'        => [ 'title', 'editor', 'thumbnail' ],
      'public'          => true,
      'taxonomies'      => [ 'category' ],
      'labels'          => [
        'name'          => __('Portfolio'),
        'add_new_item'  => __('Add New Portfolio'),
        'edit_item'     => __('Edit Portfolio'),
        'all_items'     => __('All Portfolio'),
        'singular_name' => __('Portfolio'),
        'view_item'     => __('View Portfolio')
      ],
      'menu_icon'       => 'dashicons-portfolio'
    ]);


    // FAQ post type
    register_post_type('faq', [
      'supports'        => [ 'title', 'editor' ],
      'public'          => true,
      'labels'          => [
        'name'          => __('FAQs'),
        'add_new_item'  => __('Add New FAQ'),
        'edit_item'     => __('Edit FAQ'),
        'all_items'     => __('All FAQs'),
        'singular_name' => __('FAQ')
      ],
      'menu_icon'       => 'dashicons-format-status'
    ]);

    // Testimonial post type
    register_post_type('testimonial', [
    'supports'        => [ 'title', 'editor', 'thumbnail' ],
    'public'          => true,
    'labels'          => [
      'name'          => __('Testimonials'),
      'add_new_item'  => __('Add New Testimonial'),
      'edit_item'     => __('Edit Testimonial'),
      'all_items'     => __('All Testimonials'),
      'singular_name' => __('Testimonial'),
      'view_item'     => __('View Testimonial')
  ],
  'menu_icon'         => 'dashicons-format-quote'
  ]);

    // Team post type
    register_post_type('team', [
        'supports'        => [ 'title', 'editor', 'thumbnail' ],
        'has_archive'     => true,
        'rewrite'         => [ 'slug' => 'team' ],
        'public'          => true,
        'labels'          => [
            'name'          => __('Team'),
            'add_new_item'  => __('Add New Team Member'),
            'edit_item'     => __('Edit Team Member'),
            'all_items'     => __('All Team Members'),
            'singular_name' => __('Team Member'),
            'view_item'     => __('View Team Member')
    ],
    'menu_icon'         => 'dashicons-groups'
    ]);

    // Partner post type
    register_post_type('partner', [
      'supports'        => [ 'title', 'thumbnail' ],
      'public'          => true,
      'labels'          => [
        'name'          => __('Partners'),
        'add_new_item'  => __('Add New Partner'),
        'edit_item'     => __('Edit Partner'),
        'all_items'     => __('All Partners'),
        'singular_name' => __('Partner'),
        'view_item'     => __('View Partner')
    ],
    'menu_icon'         => 'dashicons-editor-expand'
    ]);
}

add_action('after_setup_theme', 'flexstart_features');
function flexstart_features()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}

add_action('widgets_init', 'flexstart_widgets_init');
function flexstart_widgets_init()
{
    register_sidebar([
        'name'          => 'Blog Sidebar',
        'id'            => 'blog-sidebar',
        'before_widget' => '<div class="widget-item">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
