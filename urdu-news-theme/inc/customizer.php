<?php
/**
 * Theme Customizer
 *
 * @package Urdu_News_Pro
 */

/**
 * Add postMessage support for site title and description
 */
function urdu_news_customize_register_additional( $wp_customize ) {
    $wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
    $wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
    $wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

    if ( isset( $wp_customize->selective_refresh ) ) {
        $wp_customize->selective_refresh->add_partial( 'blogname', array(
            'selector'        => '.site-title a',
            'render_callback' => function() {
                bloginfo( 'name' );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'blogdescription', array(
            'selector'        => '.site-tagline',
            'render_callback' => function() {
                bloginfo( 'description' );
            },
        ) );
    }

    // Color Scheme Section
    $wp_customize->add_section( 'urdu_news_colors', array(
        'title'    => __( 'Color Scheme', 'urdu-news' ),
        'priority' => 40,
    ) );

    // Primary Color
    $wp_customize->add_setting( 'primary_color', array(
        'default'           => '#1a4d8f',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'primary_color', array(
        'label'    => __( 'Primary Color', 'urdu-news' ),
        'section'  => 'urdu_news_colors',
        'settings' => 'primary_color',
    ) ) );

    // Secondary Color
    $wp_customize->add_setting( 'secondary_color', array(
        'default'           => '#c9a961',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'secondary_color', array(
        'label'    => __( 'Secondary Color', 'urdu-news' ),
        'section'  => 'urdu_news_colors',
        'settings' => 'secondary_color',
    ) ) );

    // Accent Color
    $wp_customize->add_setting( 'accent_color', array(
        'default'           => '#2ecc71',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'accent_color', array(
        'label'    => __( 'Accent Color', 'urdu-news' ),
        'section'  => 'urdu_news_colors',
        'settings' => 'accent_color',
    ) ) );

    // Typography Section
    $wp_customize->add_section( 'urdu_news_typography', array(
        'title'    => __( 'Typography', 'urdu-news' ),
        'priority' => 50,
    ) );

    // Heading Font
    $wp_customize->add_setting( 'heading_font', array(
        'default'           => 'Jameel Noori Nastaleeq',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'heading_font', array(
        'label'    => __( 'Heading Font', 'urdu-news' ),
        'section'  => 'urdu_news_typography',
        'type'     => 'select',
        'choices'  => array(
            'Jameel Noori Nastaleeq' => 'Jameel Noori Nastaleeq',
            'Noto Nastaliq Urdu'     => 'Noto Nastaliq Urdu',
            'Alvi Nastaleeq'         => 'Alvi Nastaleeq',
        ),
    ) );

    // Body Font
    $wp_customize->add_setting( 'body_font', array(
        'default'           => 'Noto Nastaliq Urdu',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'body_font', array(
        'label'    => __( 'Body Font', 'urdu-news' ),
        'section'  => 'urdu_news_typography',
        'type'     => 'select',
        'choices'  => array(
            'Noto Nastaliq Urdu'     => 'Noto Nastaliq Urdu',
            'Jameel Noori Nastaleeq' => 'Jameel Noori Nastaleeq',
            'Alvi Nastaleeq'         => 'Alvi Nastaleeq',
        ),
    ) );

    // Base Font Size
    $wp_customize->add_setting( 'base_font_size', array(
        'default'           => '16',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'base_font_size', array(
        'label'       => __( 'Base Font Size (px)', 'urdu-news' ),
        'section'     => 'urdu_news_typography',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 12,
            'max'  => 24,
            'step' => 1,
        ),
    ) );

    // Layout Section
    $wp_customize->add_section( 'urdu_news_layout', array(
        'title'    => __( 'Layout Options', 'urdu-news' ),
        'priority' => 60,
    ) );

    // Sidebar Position
    $wp_customize->add_setting( 'sidebar_position', array(
        'default'           => 'left',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'sidebar_position', array(
        'label'    => __( 'Sidebar Position', 'urdu-news' ),
        'section'  => 'urdu_news_layout',
        'type'     => 'radio',
        'choices'  => array(
            'left'  => __( 'Left', 'urdu-news' ),
            'right' => __( 'Right', 'urdu-news' ),
        ),
    ) );

    // Container Width
    $wp_customize->add_setting( 'container_width', array(
        'default'           => '1400',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'container_width', array(
        'label'       => __( 'Container Width (px)', 'urdu-news' ),
        'section'     => 'urdu_news_layout',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 1000,
            'max'  => 2000,
            'step' => 50,
        ),
    ) );

    // Header Options Section
    $wp_customize->add_section( 'urdu_news_header', array(
        'title'    => __( 'Header Options', 'urdu-news' ),
        'priority' => 70,
    ) );

    // Show Date
    $wp_customize->add_setting( 'show_date', array(
        'default'           => true,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'show_date', array(
        'label'    => __( 'Show Date & Time', 'urdu-news' ),
        'section'  => 'urdu_news_header',
        'type'     => 'checkbox',
    ) );

    // Show Hijri Date
    $wp_customize->add_setting( 'show_hijri_date', array(
        'default'           => true,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'show_hijri_date', array(
        'label'    => __( 'Show Islamic (Hijri) Date', 'urdu-news' ),
        'section'  => 'urdu_news_header',
        'type'     => 'checkbox',
    ) );

    // Show Breaking News Ticker
    $wp_customize->add_setting( 'show_breaking_ticker', array(
        'default'           => true,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'show_breaking_ticker', array(
        'label'    => __( 'Show Breaking News Ticker', 'urdu-news' ),
        'section'  => 'urdu_news_header',
        'type'     => 'checkbox',
    ) );

    // Footer Options Section
    $wp_customize->add_section( 'urdu_news_footer', array(
        'title'    => __( 'Footer Options', 'urdu-news' ),
        'priority' => 80,
    ) );

    // Copyright Text
    $wp_customize->add_setting( 'copyright_text', array(
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'copyright_text', array(
        'label'    => __( 'Copyright Text', 'urdu-news' ),
        'section'  => 'urdu_news_footer',
        'type'     => 'textarea',
    ) );

    // Show Footer Social Icons
    $wp_customize->add_setting( 'show_footer_social', array(
        'default'           => true,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'show_footer_social', array(
        'label'    => __( 'Show Social Media Icons', 'urdu-news' ),
        'section'  => 'urdu_news_footer',
        'type'     => 'checkbox',
    ) );
}
add_action( 'customize_register', 'urdu_news_customize_register_additional' );

/**
 * Output custom CSS
 */
function urdu_news_customizer_css() {
    ?>
    <style type="text/css">
        :root {
            <?php
            // Primary Color
            $primary_color = get_theme_mod( 'primary_color', '#1a4d8f' );
            if ( $primary_color !== '#1a4d8f' ) :
                echo '--primary-color: ' . esc_attr( $primary_color ) . ';';
            endif;

            // Secondary Color
            $secondary_color = get_theme_mod( 'secondary_color', '#c9a961' );
            if ( $secondary_color !== '#c9a961' ) :
                echo '--secondary-color: ' . esc_attr( $secondary_color ) . ';';
            endif;

            // Accent Color
            $accent_color = get_theme_mod( 'accent_color', '#2ecc71' );
            if ( $accent_color !== '#2ecc71' ) :
                echo '--accent-color: ' . esc_attr( $accent_color ) . ';';
            endif;

            // Heading Font
            $heading_font = get_theme_mod( 'heading_font', 'Jameel Noori Nastaleeq' );
            if ( $heading_font !== 'Jameel Noori Nastaleeq' ) :
                echo '--font-heading: "' . esc_attr( $heading_font ) . '", serif;';
            endif;

            // Body Font
            $body_font = get_theme_mod( 'body_font', 'Noto Nastaliq Urdu' );
            if ( $body_font !== 'Noto Nastaliq Urdu' ) :
                echo '--font-body: "' . esc_attr( $body_font ) . '", serif;';
            endif;
            ?>
        }

        <?php
        // Base Font Size
        $base_font_size = get_theme_mod( 'base_font_size', 16 );
        if ( $base_font_size !== 16 ) :
        ?>
        html {
            font-size: <?php echo esc_attr( $base_font_size ); ?>px;
        }
        <?php endif; ?>

        <?php
        // Container Width
        $container_width = get_theme_mod( 'container_width', 1400 );
        if ( $container_width !== 1400 ) :
        ?>
        .container {
            max-width: <?php echo esc_attr( $container_width ); ?>px;
        }
        <?php endif; ?>

        <?php
        // Sidebar Position
        $sidebar_position = get_theme_mod( 'sidebar_position', 'left' );
        if ( $sidebar_position === 'right' ) :
        ?>
        .main-content-wrapper {
            grid-template-columns: 350px 1fr !important;
        }
        <?php endif; ?>
    </style>
    <?php
}
add_action( 'wp_head', 'urdu_news_customizer_css' );

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously
 */
function urdu_news_customize_preview_js() {
    wp_enqueue_script( 'urdu-news-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), '1.0.0', true );
}
add_action( 'customize_preview_init', 'urdu_news_customize_preview_js' );
