<?php

function remove_core_updates()
{
    global $wp_version;
    return (object)array('last_checked' => time(), 'version_checked' => $wp_version,);
}

add_filter('pre_site_transient_update_core', 'remove_core_updates');
add_filter('pre_site_transient_update_plugins', 'remove_core_updates');
add_filter('pre_site_transient_update_themes', 'remove_core_updates');


if (!isset($content_width)) {
    $content_width = 1440;
}

if (!function_exists('Setup')) :
    function Setup()
    {

        load_theme_textdomain('car-service', get_template_directory() . '/languages');

        add_theme_support('title-tag');

        add_post_type_support('page', 'post-formats');
        add_post_type_support('services', 'post-formats');

        add_theme_support('post-thumbnails');
        set_post_thumbnail_size(825, 510, true);

        register_nav_menus(array(
            'primary-menu' => __('Primary Menu', 'car-service'),
            'footer-menu' => __('Footer Menu', 'car-service'),
        ));

        add_theme_support('html5', array(
            'search-form', 'comment-form', 'comment-list', 'gallery', 'caption'
        ));

        add_theme_support('post-formats', array(
            'aside', 'image', 'video', 'quote', 'link', 'gallery', 'status', 'audio', 'chat'
        ));

    }
endif;
add_action('after_setup_theme', 'Setup');

/**
 * Add support for core custom logo.
 *
 * @link https://codex.wordpress.org/Theme_Logo
 */
$logo_width = 300;
$logo_height = 100;

add_theme_support(
    'custom-logo',
    array(
        'height' => $logo_height,
        'width' => $logo_width,
        'flex-width' => true,
        'flex-height' => true,
        'unlink-homepage-logo' => true,
    )
);

function Widgets()
{
    register_sidebar(array(
        'name' => __('Widget Area', 'car-service'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here to appear in your sidebar.', 'car-service'),
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget' => '</aside>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}

add_action('widgets_init', 'Widgets');

add_action('init', 'excerpt_page');
function excerpt_page()
{
    add_post_type_support('page', 'excerpt');
}

function Install_Scripts()
{
    wp_enqueue_style('awesome', '//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css');
    wp_enqueue_style('owl_carousel', get_template_directory_uri() . '/assets/css/owl.carousel.min.css');
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
//    wp_enqueue_style('owl_carousel_css', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css');


    wp_enqueue_style('style', get_stylesheet_uri());

    wp_enqueue_script('slick', '//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js', array('jquery'), '', true);
    wp_enqueue_script('owl', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), '', true);
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/jquery-3.7.1.min.js', array('jquery'), '', true);
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), '', true);
    wp_enqueue_script('script', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), '', true);
}

add_action('wp_enqueue_scripts', 'Install_Scripts');


add_action('tgmpa_register', 'Required_Plugins');
add_action('admin_menu', 'Remove_Unused_Pages');
function Remove_Unused_Pages()
{
    remove_menu_page('edit-comments.php');
}

add_action('admin_bar_menu', 'Remove_Nodes', 999);
function Remove_Nodes()
{
    global $wp_admin_bar;
    $wp_admin_bar->remove_node('comments');
    $wp_admin_bar->remove_node('updates');
    $wp_admin_bar->remove_node('wpseo-menu');
    $wp_admin_bar->remove_node('new-content');
    $wp_admin_bar->remove_node('wp-logo');
}


// Allow SVG
add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {

    global $wp_version;
    if ($wp_version !== '6.6.1') {
        return $data;
    }

    $filetype = wp_check_filetype($filename, $mimes);

    return [
        'ext' => $filetype['ext'],
        'type' => $filetype['type'],
        'proper_filename' => $data['proper_filename']
    ];

}, 10, 4);

function cc_mime_types($mimes)
{
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}

add_filter('upload_mimes', 'cc_mime_types');

function fix_svg()
{
    echo '<style type="text/css">
        .attachment-266x266, .thumbnail img {
             width: 100% !important;
             height: auto !important;
        }
        </style>';
}

add_action('admin_head', 'fix_svg');

function custom_post_type_services()
{

    $labels = array(
        'name' => _x('Services', 'Post Type General Name', 'text_domain'),
        'singular_name' => _x('Service', 'Post Type Singular Name', 'text_domain'),
        'menu_name' => __('Services', 'text_domain'),
        'name_admin_bar' => __('Service', 'text_domain'),
        'archives' => __('Service Archives', 'text_domain'),
        'attributes' => __('Service Attributes', 'text_domain'),
        'parent_item_colon' => __('Parent Service:', 'text_domain'),
        'all_items' => __('All Services', 'text_domain'),
        'add_new_item' => __('Add New Service', 'text_domain'),
        'add_new' => __('Add New', 'text_domain'),
        'new_item' => __('New Service', 'text_domain'),
        'edit_item' => __('Edit Service', 'text_domain'),
        'update_item' => __('Update Service', 'text_domain'),
        'view_item' => __('View Service', 'text_domain'),
        'view_items' => __('View Services', 'text_domain'),
        'search_items' => __('Search Service', 'text_domain'),
        'not_found' => __('Not found', 'text_domain'),
        'not_found_in_trash' => __('Not found in Trash', 'text_domain'),
        'featured_image' => __('Featured Image', 'text_domain'),
        'set_featured_image' => __('Set featured image', 'text_domain'),
        'remove_featured_image' => __('Remove featured image', 'text_domain'),
        'use_featured_image' => __('Use as featured image', 'text_domain'),
        'insert_into_item' => __('Insert into service', 'text_domain'),
        'uploaded_to_this_item' => __('Uploaded to this service', 'text_domain'),
        'items_list' => __('Services list', 'text_domain'),
        'items_list_navigation' => __('Services list navigation', 'text_domain'),
        'filter_items_list' => __('Filter services list', 'text_domain'),
    );
    $args = array(
        'label' => __('Service', 'text_domain'),
        'description' => __('Post Type Description', 'text_domain'),
        'labels' => $labels,
        'supports' => array('title', 'editor', 'thumbnail', 'revisions', 'custom-fields',),
        'taxonomies' => array('category'),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true,
    );
    register_post_type('service', $args);

}

add_action('init', 'custom_post_type_services', 0);

if (function_exists('acf_add_options_page')) {

    acf_add_options_page(array(
        'page_title' => 'Reviews Settings',
        'menu_title' => 'Reviews Settings',
        'menu_slug' => 'theme-review-settings',
        'capability' => 'edit_posts',
        'redirect' => false,
        'icon_url'    => 'dashicons-admin-settings',
    ));

    acf_add_options_page(array(
        'page_title' => 'Footer Settings',
        'menu_title' => 'Footer Settings',
        'menu_slug' => 'theme-footer-settings',
        'capability' => 'edit_posts',
        'redirect' => false,
        'icon_url'    => 'dashicons-admin-settings',
    ));

    acf_add_options_page(array(
        'page_title' => 'Contact Settings',
        'menu_title' => 'Contact Settings',
        'menu_slug' => 'theme-contact-settings',
        'capability' => 'edit_posts',
        'redirect' => false,
        'icon_url'    => 'dashicons-admin-settings',
    ));

}
