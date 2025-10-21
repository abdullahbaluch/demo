<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">

    <!-- Top Bar / Header -->
    <div class="top-bar">
        <div class="container">
            <!-- Logo and Site Title -->
            <div class="site-logo">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <div class="site-branding">
                        <h1 class="site-title">
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                                <?php bloginfo( 'name' ); ?>
                            </a>
                        </h1>
                        <?php
                        $tagline = get_theme_mod( 'site_tagline_urdu', 'آپ کی ہر خبر، ہر پل کی اطلاع' );
                        if ( $tagline ) :
                        ?>
                            <p class="site-tagline"><?php echo esc_html( $tagline ); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Breaking News Ticker -->
            <div class="breaking-news-ticker">
                <span class="ticker-label">بریکنگ نیوز</span>
                <div class="ticker-content" id="breaking-ticker">
                    <?php
                    $breaking_query = urdu_news_get_breaking_news( 5 );
                    if ( $breaking_query->have_posts() ) :
                        $headlines = array();
                        while ( $breaking_query->have_posts() ) :
                            $breaking_query->the_post();
                            $headlines[] = get_the_title();
                        endwhile;
                        wp_reset_postdata();
                        echo esc_html( implode( ' • ', $headlines ) );
                    else :
                        echo 'تازہ ترین خبروں کے لیے ہمارے ساتھ رہیں';
                    endif;
                    ?>
                </div>
            </div>

            <!-- Top Bar Meta -->
            <div class="top-bar-meta">
                <!-- Date & Time -->
                <div class="datetime">
                    <span class="datetime-item gregorian">
                        <?php echo urdu_news_get_formatted_date(); ?>
                    </span>
                    <span class="datetime-item islamic">
                        <?php echo urdu_news_get_hijri_date(); ?>
                    </span>
                </div>

                <!-- Search Bar -->
                <div class="search-bar">
                    <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <input type="search"
                               class="search-field"
                               placeholder="تلاش کریں..."
                               value="<?php echo get_search_query(); ?>"
                               name="s"
                               aria-label="تلاش">
                    </form>
                </div>

                <!-- Social Media Icons -->
                <div class="social-media-icons">
                    <?php
                    $social_networks = array(
                        'facebook'  => array( 'icon' => 'fa-facebook-f', 'label' => 'Facebook' ),
                        'twitter'   => array( 'icon' => 'fa-twitter', 'label' => 'Twitter' ),
                        'instagram' => array( 'icon' => 'fa-instagram', 'label' => 'Instagram' ),
                        'youtube'   => array( 'icon' => 'fa-youtube', 'label' => 'YouTube' ),
                        'whatsapp'  => array( 'icon' => 'fa-whatsapp', 'label' => 'WhatsApp' ),
                    );

                    foreach ( $social_networks as $network => $data ) :
                        $url = get_theme_mod( $network . '_url' );
                        if ( $url ) :
                    ?>
                        <a href="<?php echo esc_url( $url ); ?>"
                           class="social-icon"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="<?php echo esc_attr( $data['label'] ); ?>">
                            <i class="fab <?php echo esc_attr( $data['icon'] ); ?>"></i>
                        </a>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </div>

                <!-- Theme Toggle (Dark/Light Mode) -->
                <?php if ( get_theme_mod( 'enable_dark_mode', false ) ) : ?>
                    <button class="theme-toggle" id="theme-toggle" aria-label="تھیم تبدیل کریں">
                        <i class="fas fa-moon"></i>
                    </button>
                <?php endif; ?>

                <!-- Language Toggle -->
                <button class="language-toggle" aria-label="زبان تبدیل کریں">
                    اردو / English
                </button>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="main-navigation" role="navigation" aria-label="اصل مینو">
        <div class="container">
            <button class="mobile-menu-toggle" aria-label="مینو کھولیں" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>

            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_class'     => 'nav-menu',
                'container'      => false,
                'fallback_cb'    => 'urdu_news_default_menu',
            ) );
            ?>
        </div>
    </nav>

    <div id="content" class="site-content">
