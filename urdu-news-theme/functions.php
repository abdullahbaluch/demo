<?php
/**
 * Urdu News Pro Theme Functions
 *
 * @package Urdu_News_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Theme Setup
 */
function urdu_news_setup() {
    // Add theme support
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'urdu-news' ),
        'footer'  => __( 'Footer Menu', 'urdu-news' ),
    ) );

    // Add image sizes
    add_image_size( 'hero-large', 1400, 600, true );
    add_image_size( 'news-card', 600, 400, true );
    add_image_size( 'news-thumbnail', 300, 200, true );
    add_image_size( 'video-thumbnail', 400, 250, true );

    // Load text domain
    load_theme_textdomain( 'urdu-news', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'urdu_news_setup' );

/**
 * Enqueue scripts and styles
 */
function urdu_news_scripts() {
    // Main stylesheet
    wp_enqueue_style( 'urdu-news-style', get_stylesheet_uri(), array(), '1.0.0' );

    // Custom CSS
    wp_enqueue_style( 'urdu-news-custom', get_template_directory_uri() . '/css/custom.css', array(), '1.0.0' );

    // Font Awesome
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );

    // Main JavaScript
    wp_enqueue_script( 'urdu-news-main', get_template_directory_uri() . '/js/main.js', array( 'jquery' ), '1.0.0', true );

    // Pass data to JavaScript
    wp_localize_script( 'urdu-news-main', 'urduNewsData', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'urdu-news-nonce' ),
    ) );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'urdu_news_scripts' );

/**
 * Register widget areas
 */
function urdu_news_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Main Sidebar', 'urdu-news' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Add widgets here to appear in your sidebar.', 'urdu-news' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Area 1', 'urdu-news' ),
        'id'            => 'footer-1',
        'description'   => __( 'Add widgets here to appear in footer area 1.', 'urdu-news' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Area 2', 'urdu-news' ),
        'id'            => 'footer-2',
        'description'   => __( 'Add widgets here to appear in footer area 2.', 'urdu-news' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Area 3', 'urdu-news' ),
        'id'            => 'footer-3',
        'description'   => __( 'Add widgets here to appear in footer area 3.', 'urdu-news' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Area 4', 'urdu-news' ),
        'id'            => 'footer-4',
        'description'   => __( 'Add widgets here to appear in footer area 4.', 'urdu-news' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'urdu_news_widgets_init' );

/**
 * Custom post types
 */
function urdu_news_custom_post_types() {
    // Live News Feed
    register_post_type( 'live_feed', array(
        'labels' => array(
            'name'          => __( 'Live Feeds', 'urdu-news' ),
            'singular_name' => __( 'Live Feed', 'urdu-news' ),
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => array( 'title', 'editor', 'thumbnail' ),
        'menu_icon'    => 'dashicons-rss',
    ) );

    // Citizen Journalism
    register_post_type( 'citizen_news', array(
        'labels' => array(
            'name'          => __( 'Citizen News', 'urdu-news' ),
            'singular_name' => __( 'Citizen News', 'urdu-news' ),
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'author' ),
        'menu_icon'    => 'dashicons-groups',
    ) );

    // Video Shorts
    register_post_type( 'video_short', array(
        'labels' => array(
            'name'          => __( 'Video Shorts', 'urdu-news' ),
            'singular_name' => __( 'Video Short', 'urdu-news' ),
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'author' ),
        'menu_icon'    => 'dashicons-video-alt3',
    ) );

    // Investigative Journalism
    register_post_type( 'investigative', array(
        'labels' => array(
            'name'          => __( 'Investigative Reports', 'urdu-news' ),
            'singular_name' => __( 'Investigative Report', 'urdu-news' ),
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'author', 'comments' ),
        'menu_icon'    => 'dashicons-search',
    ) );
}
add_action( 'init', 'urdu_news_custom_post_types' );

/**
 * Register custom taxonomies
 */
function urdu_news_taxonomies() {
    // News Categories
    register_taxonomy( 'news_category', array( 'post', 'investigative', 'citizen_news' ), array(
        'labels' => array(
            'name'          => __( 'News Categories', 'urdu-news' ),
            'singular_name' => __( 'News Category', 'urdu-news' ),
        ),
        'hierarchical'  => true,
        'show_in_rest'  => true,
        'rewrite'       => array( 'slug' => 'category' ),
    ) );

    // Regions
    register_taxonomy( 'region', array( 'post', 'citizen_news' ), array(
        'labels' => array(
            'name'          => __( 'Regions', 'urdu-news' ),
            'singular_name' => __( 'Region', 'urdu-news' ),
        ),
        'hierarchical'  => true,
        'show_in_rest'  => true,
        'rewrite'       => array( 'slug' => 'region' ),
    ) );
}
add_action( 'init', 'urdu_news_taxonomies' );

/**
 * AJAX handler for live feeds
 */
function urdu_news_get_live_feeds() {
    check_ajax_referer( 'urdu-news-nonce', 'nonce' );

    $args = array(
        'post_type'      => 'live_feed',
        'posts_per_page' => 10,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    $query = new WP_Query( $args );
    $feeds = array();

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $feeds[] = array(
                'id'        => get_the_ID(),
                'title'     => get_the_title(),
                'content'   => get_the_excerpt(),
                'timestamp' => human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) ),
                'url'       => get_permalink(),
            );
        }
    }
    wp_reset_postdata();

    wp_send_json_success( $feeds );
}
add_action( 'wp_ajax_get_live_feeds', 'urdu_news_get_live_feeds' );
add_action( 'wp_ajax_nopriv_get_live_feeds', 'urdu_news_get_live_feeds' );

/**
 * Get Hijri (Islamic) date
 */
function urdu_news_get_hijri_date() {
    // This is a simplified version. For accurate Hijri dates, use a proper library
    $gregorian_date = new DateTime();
    $hijri_year = $gregorian_date->format('Y') - 579;

    $hijri_months = array(
        'محرم',
        'صفر',
        'ربیع الاول',
        'ربیع الثانی',
        'جمادی الاول',
        'جمادی الثانی',
        'رجب',
        'شعبان',
        'رمضان',
        'شوال',
        'ذوالقعدہ',
        'ذوالحجہ'
    );

    $month_index = ((int)$gregorian_date->format('m') - 1) % 12;

    return $gregorian_date->format('d') . ' ' . $hijri_months[$month_index] . ' ' . $hijri_year;
}

/**
 * Get Urdu day name
 */
function urdu_news_get_urdu_day() {
    $days = array(
        'Sunday'    => 'اتوار',
        'Monday'    => 'پیر',
        'Tuesday'   => 'منگل',
        'Wednesday' => 'بدھ',
        'Thursday'  => 'جمعرات',
        'Friday'    => 'جمعہ',
        'Saturday'  => 'ہفتہ'
    );

    return $days[date('l')];
}

/**
 * Get Urdu month name
 */
function urdu_news_get_urdu_month() {
    $months = array(
        'January'   => 'جنوری',
        'February'  => 'فروری',
        'March'     => 'مارچ',
        'April'     => 'اپریل',
        'May'       => 'مئی',
        'June'      => 'جون',
        'July'      => 'جولائی',
        'August'    => 'اگست',
        'September' => 'ستمبر',
        'October'   => 'اکتوبر',
        'November'  => 'نومبر',
        'December'  => 'دسمبر'
    );

    return $months[date('F')];
}

/**
 * Convert English numbers to Urdu
 */
function urdu_news_convert_to_urdu_numbers( $number ) {
    $english = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
    $urdu = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );

    return str_replace( $english, $urdu, $number );
}

/**
 * Get formatted Urdu date
 */
function urdu_news_get_formatted_date() {
    $day = urdu_news_get_urdu_day();
    $date = urdu_news_convert_to_urdu_numbers( date( 'd' ) );
    $month = urdu_news_get_urdu_month();
    $year = urdu_news_convert_to_urdu_numbers( date( 'Y' ) );

    return $day . '، ' . $date . ' ' . $month . ' ' . $year;
}

/**
 * Custom excerpt length
 */
function urdu_news_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'urdu_news_excerpt_length' );

/**
 * Custom excerpt more
 */
function urdu_news_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'urdu_news_excerpt_more' );

/**
 * Add custom body classes
 */
function urdu_news_body_classes( $classes ) {
    if ( ! is_singular() ) {
        $classes[] = 'hfeed';
    }

    // Add RTL class
    $classes[] = 'rtl';

    return $classes;
}
add_filter( 'body_class', 'urdu_news_body_classes' );

/**
 * Get popular posts
 */
function urdu_news_get_popular_posts( $limit = 5 ) {
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => $limit,
        'orderby'        => 'comment_count',
        'order'          => 'DESC',
    );

    return new WP_Query( $args );
}

/**
 * Get breaking news
 */
function urdu_news_get_breaking_news( $limit = 5 ) {
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => $limit,
        'meta_key'       => 'breaking_news',
        'meta_value'     => '1',
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    return new WP_Query( $args );
}

/**
 * Add meta box for breaking news
 */
function urdu_news_add_meta_boxes() {
    add_meta_box(
        'urdu_news_breaking',
        __( 'Breaking News', 'urdu-news' ),
        'urdu_news_breaking_callback',
        'post',
        'side',
        'high'
    );
}
add_action( 'add_meta_boxes', 'urdu_news_add_meta_boxes' );

/**
 * Breaking news meta box callback
 */
function urdu_news_breaking_callback( $post ) {
    wp_nonce_field( 'urdu_news_breaking_nonce', 'urdu_news_breaking_nonce' );
    $value = get_post_meta( $post->ID, 'breaking_news', true );
    ?>
    <label>
        <input type="checkbox" name="breaking_news" value="1" <?php checked( $value, '1' ); ?>>
        <?php _e( 'Mark as Breaking News', 'urdu-news' ); ?>
    </label>
    <?php
}

/**
 * Save breaking news meta
 */
function urdu_news_save_breaking_meta( $post_id ) {
    if ( ! isset( $_POST['urdu_news_breaking_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( $_POST['urdu_news_breaking_nonce'], 'urdu_news_breaking_nonce' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $value = isset( $_POST['breaking_news'] ) ? '1' : '0';
    update_post_meta( $post_id, 'breaking_news', $value );
}
add_action( 'save_post', 'urdu_news_save_breaking_meta' );

/**
 * Customizer settings
 */
function urdu_news_customize_register( $wp_customize ) {
    // Site Identity section
    $wp_customize->add_setting( 'site_tagline_urdu', array(
        'default'           => 'آپ کی ہر خبر، ہر پل کی اطلاع',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'site_tagline_urdu', array(
        'label'    => __( 'Site Tagline (Urdu)', 'urdu-news' ),
        'section'  => 'title_tagline',
        'type'     => 'text',
    ) );

    // Theme Options section
    $wp_customize->add_section( 'urdu_news_options', array(
        'title'    => __( 'Theme Options', 'urdu-news' ),
        'priority' => 30,
    ) );

    // Enable dark mode
    $wp_customize->add_setting( 'enable_dark_mode', array(
        'default'           => false,
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'enable_dark_mode', array(
        'label'    => __( 'Enable Dark Mode Toggle', 'urdu-news' ),
        'section'  => 'urdu_news_options',
        'type'     => 'checkbox',
    ) );

    // Social media links
    $social_networks = array(
        'facebook'  => 'Facebook',
        'twitter'   => 'Twitter',
        'instagram' => 'Instagram',
        'youtube'   => 'YouTube',
        'whatsapp'  => 'WhatsApp',
    );

    foreach ( $social_networks as $network => $label ) {
        $wp_customize->add_setting( $network . '_url', array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( $network . '_url', array(
            'label'    => $label . ' URL',
            'section'  => 'urdu_news_options',
            'type'     => 'url',
        ) );
    }
}
add_action( 'customize_register', 'urdu_news_customize_register' );

/**
 * Include custom post templates
 */
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';
