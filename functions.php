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

        load_theme_textdomain('dentone', get_template_directory() . '/languages');

        add_theme_support('title-tag');

        add_post_type_support('page', 'post-formats');
        add_post_type_support('services', 'post-formats');

        add_theme_support('post-thumbnails');
        set_post_thumbnail_size(825, 510, true);

        register_nav_menus(array(
            'primary-menu' => __('Primary Menu', 'dentone'),
            'footer-menu' => __('Footer Menu', 'dentone'),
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
        'name' => __('Widget Area', 'dentone'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here to appear in your sidebar.', 'dentone'),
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
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
    wp_enqueue_style('swiper-theme', get_template_directory_uri() . '/assets/css/swiper-bundle.min.css');

    wp_enqueue_style('style', get_stylesheet_uri());
    wp_enqueue_style('responsive', get_template_directory_uri() . '/assets/css/responsive.css');

    wp_enqueue_script('jquery');
    wp_enqueue_script('swiper-js', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js', array('jquery'), '', true);
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), '', true);
    wp_enqueue_script('woo-filter', get_template_directory_uri() . '/assets/js/woo-filters.js', array('jquery'), '', true);
    wp_enqueue_script('script', get_template_directory_uri() . '/assets/js/app.js', array('jquery'), '', true);
}

add_action('wp_enqueue_scripts', 'Install_Scripts');

// WooCommerce: 4 products per row
add_filter('loop_shop_columns', function() { return 4; });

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

if (function_exists('acf_add_options_page')) {

    acf_add_options_page(array(
        'page_title' => 'Common Settings',
        'menu_title' => 'Common Settings',
        'menu_slug' => 'common-settings',
        'capability' => 'edit_posts',
        'redirect' => false,
        'icon_url' => 'dashicons-admin-settings',
    ));
}

function register_my_menus()
{
    register_nav_menus(
        array(
            'top-menu' => __('Top Menu'), // Locația meniului
        )
    );
}

add_action('init', 'register_my_menus');

add_filter('wpcf7_autop_or_not', '__return_false');

function na_remove_slug($post_link, $post, $leavename)
{

    // Apply to both 'services' and 'package' post types
    if (!in_array($post->post_type, array('service')) || 'publish' != $post->post_status) {
        return $post_link;
    }

    // Remove the custom post type slug
    $post_link = str_replace('/' . $post->post_type . '/', '/', $post_link);

    return $post_link;
}

add_filter('post_type_link', 'na_remove_slug', 10, 3);

function na_parse_request($query)
{

    if (!$query->is_main_query() || 2 != count($query->query) || !isset($query->query['page'])) {
        return;
    }

    if (!empty($query->query['name'])) {
        // Add support for 'services', 'package', and other types in the query
        $query->set('post_type', array('service', 'category-taxonomy', 'post'));
    }
}

add_action('pre_get_posts', 'na_parse_request');

add_action('wp_enqueue_scripts', 'enqueue_ajax_add_to_cart_script');
function enqueue_ajax_add_to_cart_script()
{
    wp_enqueue_script('wc-add-to-cart');
    wp_enqueue_script('wc-cart-fragments');
}

add_filter('woocommerce_add_to_cart_fragments', 'iconic_cart_count_fragments');

function iconic_cart_count_fragments($fragments)
{
    ob_start(); ?>
    <div class="count__cart"><?php echo WC()->cart->get_cart_contents_count(); ?></div>
    <?php
    $fragments['.count__cart'] = ob_get_clean();
    return $fragments;
}

add_action('after_setup_theme', function () {
    add_theme_support('woocommerce');
});

// Remove WooCommerce default sidebar
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

// Disable WooCommerce default styles
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Add second product image on hover in archive pages
add_action( 'woocommerce_before_shop_loop_item_title', 'vesa_show_second_image', 11 );
function vesa_show_second_image() {
    global $product;
    $gallery_ids = $product->get_gallery_image_ids();
    if ( ! empty( $gallery_ids[0] ) ) {
        $alt = get_post_meta( $gallery_ids[0], '_wp_attachment_image_alt', true );
        echo wp_get_attachment_image(
            $gallery_ids[0],
            'woocommerce_thumbnail',
            false,
            array(
                'class' => 'wvs-archive-product-image wvs-hover-image',
                'alt'   => $alt,
            )
        );
    }
}