<?php
/**
 * Front Page Template
 *
 * @package Urdu_News_Pro
 */

get_header();
?>

<div class="container">

    <!-- Hero Section / Main Story Banner -->
    <?php
    $hero_query = new WP_Query( array(
        'posts_per_page' => 1,
        'meta_key'       => 'featured_post',
        'meta_value'     => '1',
    ) );

    if ( ! $hero_query->have_posts() ) {
        $hero_query = new WP_Query( array(
            'posts_per_page' => 1,
        ) );
    }

    if ( $hero_query->have_posts() ) :
        while ( $hero_query->have_posts() ) :
            $hero_query->the_post();
    ?>
    <section class="hero-section">
        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'hero-large', array( 'class' => 'hero-image' ) ); ?>
        <?php endif; ?>

        <div class="hero-overlay">
            <?php
            $categories = get_the_category();
            if ( ! empty( $categories ) ) :
            ?>
                <span class="hero-category"><?php echo esc_html( $categories[0]->name ); ?></span>
            <?php endif; ?>

            <h2 class="hero-headline">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>

            <p class="hero-summary">
                <?php echo wp_trim_words( get_the_excerpt(), 30, '...' ); ?>
            </p>

            <a href="<?php the_permalink(); ?>" class="btn-read-more">
                مزید پڑھیں
            </a>
        </div>
    </section>
    <?php
        endwhile;
        wp_reset_postdata();
    endif;
    ?>

    <!-- Main Content Layout -->
    <div class="main-content-wrapper" style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem; margin-top: 2rem;">

        <!-- Primary Content Area -->
        <div class="primary-content">

            <!-- Live News Feeds Section -->
            <section class="live-feeds-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <span class="live-indicator">
                            <span class="live-dot"></span>
                            لائیو
                        </span>
                        لائیو نیوز فیڈز
                    </h2>
                    <a href="<?php echo esc_url( home_url( '/live-news' ) ); ?>" class="view-all-link">
                        تمام لائیو فیڈز دیکھیں
                    </a>
                </div>

                <div class="live-feed-items" id="live-feed-container">
                    <?php
                    $live_feeds = new WP_Query( array(
                        'post_type'      => 'live_feed',
                        'posts_per_page' => 10,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    ) );

                    if ( $live_feeds->have_posts() ) :
                        while ( $live_feeds->have_posts() ) :
                            $live_feeds->the_post();
                    ?>
                        <div class="live-feed-item">
                            <span class="feed-timestamp">
                                <?php
                                printf(
                                    '%s پہلے',
                                    human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) )
                                );
                                ?>
                            </span>
                            <p class="feed-text">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </p>
                        </div>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                    ?>
                        <p>ابھی کوئی لائیو اپڈیٹ موجود نہیں ہے۔</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Latest News Section -->
            <section class="latest-news-section" style="margin-top: 3rem;">
                <div class="section-header">
                    <h2 class="section-title">تازہ ترین خبریں</h2>
                    <a href="<?php echo esc_url( home_url( '/news' ) ); ?>" class="view-all-link">
                        تمام خبریں دیکھیں
                    </a>
                </div>

                <div class="content-grid">
                    <?php
                    $latest_news = new WP_Query( array(
                        'posts_per_page' => 6,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    ) );

                    if ( $latest_news->have_posts() ) :
                        while ( $latest_news->have_posts() ) :
                            $latest_news->the_post();
                            get_template_part( 'template-parts/content', 'card' );
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </section>

            <!-- Regional News Section -->
            <section class="regional-news-section" style="margin-top: 3rem;">
                <div class="section-header">
                    <h2 class="section-title">علاقائی خبریں</h2>
                    <a href="<?php echo esc_url( home_url( '/regional' ) ); ?>" class="view-all-link">
                        تمام علاقائی خبریں
                    </a>
                </div>

                <div class="content-grid">
                    <?php
                    $regional_news = new WP_Query( array(
                        'posts_per_page' => 3,
                        'tax_query'      => array(
                            array(
                                'taxonomy' => 'region',
                                'operator' => 'EXISTS',
                            ),
                        ),
                    ) );

                    if ( $regional_news->have_posts() ) :
                        while ( $regional_news->have_posts() ) :
                            $regional_news->the_post();
                            get_template_part( 'template-parts/content', 'card' );
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </section>

            <!-- International News Section -->
            <section class="international-news-section" style="margin-top: 3rem;">
                <div class="section-header">
                    <h2 class="section-title">بین الاقوامی خبریں</h2>
                    <a href="<?php echo esc_url( home_url( '/international' ) ); ?>" class="view-all-link">
                        تمام بین الاقوامی خبریں
                    </a>
                </div>

                <div class="content-grid">
                    <?php
                    $intl_news = new WP_Query( array(
                        'posts_per_page' => 3,
                        'category_name'  => 'international',
                    ) );

                    if ( $intl_news->have_posts() ) :
                        while ( $intl_news->have_posts() ) :
                            $intl_news->the_post();
                            get_template_part( 'template-parts/content', 'card' );
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </section>

            <!-- Investigative Journalism Section -->
            <section class="investigative-section" style="margin-top: 3rem;">
                <span class="special-badge">خصوصی رپورٹ</span>
                <div class="section-header">
                    <h2 class="section-title">تحقیقاتی صحافت</h2>
                    <a href="<?php echo esc_url( home_url( '/investigative' ) ); ?>" class="view-all-link">
                        تمام تحقیقاتی رپورٹس
                    </a>
                </div>

                <div class="content-grid">
                    <?php
                    $investigative = new WP_Query( array(
                        'post_type'      => 'investigative',
                        'posts_per_page' => 3,
                    ) );

                    if ( $investigative->have_posts() ) :
                        while ( $investigative->have_posts() ) :
                            $investigative->the_post();
                            get_template_part( 'template-parts/content', 'card' );
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </section>

            <!-- Citizen Journalism Section -->
            <section class="citizen-journalism-section" style="margin-top: 3rem;">
                <div class="section-header">
                    <h2 class="section-title">شہری صحافت - آپ کی آواز</h2>
                </div>

                <!-- Text Shorts -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem;">تحریری خبریں</h3>
                    <div class="content-grid">
                        <?php
                        $citizen_text = new WP_Query( array(
                            'post_type'      => 'citizen_news',
                            'posts_per_page' => 3,
                        ) );

                        if ( $citizen_text->have_posts() ) :
                            while ( $citizen_text->have_posts() ) :
                                $citizen_text->the_post();
                                get_template_part( 'template-parts/content', 'card' );
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>

                <!-- Video Shorts -->
                <div>
                    <h3 style="margin-bottom: 1rem;">ویڈیو شارٹس</h3>
                    <div class="video-grid">
                        <?php
                        $video_shorts = new WP_Query( array(
                            'post_type'      => 'video_short',
                            'posts_per_page' => 4,
                        ) );

                        if ( $video_shorts->have_posts() ) :
                            while ( $video_shorts->have_posts() ) :
                                $video_shorts->the_post();
                        ?>
                            <div class="video-card">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'video-thumbnail', array( 'class' => 'video-thumbnail' ) ); ?>
                                <?php endif; ?>
                                <div class="video-play-icon">
                                    <i class="fas fa-play"></i>
                                </div>
                                <div style="padding: 0.5rem;">
                                    <h4 style="font-size: 1rem; margin: 0;">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h4>
                                </div>
                            </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>

                <!-- Submission CTA -->
                <div class="submission-cta">
                    <h3>اپنی خبر شیئر کریں</h3>
                    <p>کیا آپ کے پاس کوئی خبر یا واقعہ ہے؟ ہمارے ساتھ شیئر کریں!</p>
                    <a href="<?php echo esc_url( home_url( '/submit-news' ) ); ?>" class="btn-submit">
                        اپنی خبر بھیجیں
                    </a>
                    <p style="font-size: 0.875rem; margin-top: 0.5rem; opacity: 0.9;">
                        نوٹ: تمام خبریں اشاعت سے پہلے جانچی جاتی ہیں
                    </p>
                </div>
            </section>

            <!-- Opinion Section -->
            <section class="opinion-section" style="margin-top: 3rem;">
                <div class="section-header">
                    <h2 class="section-title">آراء</h2>
                </div>

                <!-- Op-Ed -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem;">کالم نگاروں کی آراء</h3>
                    <div class="opinion-grid">
                        <?php
                        $opeds = new WP_Query( array(
                            'category_name'  => 'op-ed',
                            'posts_per_page' => 3,
                        ) );

                        if ( $opeds->have_posts() ) :
                            while ( $opeds->have_posts() ) :
                                $opeds->the_post();
                        ?>
                            <article class="opinion-card">
                                <div class="author-card">
                                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 60, '', '', array( 'class' => 'author-photo' ) ); ?>
                                    <div class="author-info">
                                        <h4 class="author-name"><?php the_author(); ?></h4>
                                        <p class="author-bio">
                                            <?php echo wp_trim_words( get_the_author_meta( 'description' ), 10 ); ?>
                                        </p>
                                    </div>
                                </div>
                                <h3 class="news-card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <p class="news-card-excerpt">
                                    <?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
                                </p>
                                <div class="news-meta">
                                    <span><?php echo get_the_date(); ?></span>
                                </div>
                            </article>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>

                <!-- Editorial -->
                <div>
                    <h3 style="margin-bottom: 1rem;">اداریہ</h3>
                    <?php
                    $editorial = new WP_Query( array(
                        'category_name'  => 'editorial',
                        'posts_per_page' => 1,
                    ) );

                    if ( $editorial->have_posts() ) :
                        while ( $editorial->have_posts() ) :
                            $editorial->the_post();
                    ?>
                        <article style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); padding: 2rem; border-radius: 8px; color: white;">
                            <h3 style="color: white; margin-bottom: 1rem;">
                                <a href="<?php the_permalink(); ?>" style="color: white;">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            <p style="line-height: 1.8;">
                                <?php echo wp_trim_words( get_the_excerpt(), 40 ); ?>
                            </p>
                            <a href="<?php the_permalink(); ?>" class="btn-read-more" style="margin-top: 1rem;">
                                مزید پڑھیں
                            </a>
                        </article>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </section>

            <!-- Category Sections (Sports, Art, Tech, Finance) -->
            <?php
            $category_sections = array(
                array( 'slug' => 'sports', 'name' => 'کھیل' ),
                array( 'slug' => 'art', 'name' => 'فن' ),
                array( 'slug' => 'tech', 'name' => 'ٹیک' ),
                array( 'slug' => 'finance', 'name' => 'فنانس' ),
            );

            foreach ( $category_sections as $cat_section ) :
                $cat_query = new WP_Query( array(
                    'category_name'  => $cat_section['slug'],
                    'posts_per_page' => 3,
                ) );

                if ( $cat_query->have_posts() ) :
            ?>
                <section class="category-section" style="margin-top: 3rem;">
                    <div class="section-header">
                        <h2 class="section-title"><?php echo esc_html( $cat_section['name'] ); ?></h2>
                        <a href="<?php echo esc_url( home_url( '/' . $cat_section['slug'] ) ); ?>" class="view-all-link">
                            تمام دیکھیں
                        </a>
                    </div>

                    <div class="content-grid">
                        <?php
                        while ( $cat_query->have_posts() ) :
                            $cat_query->the_post();
                            get_template_part( 'template-parts/content', 'card' );
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </div>
                </section>
            <?php
                endif;
            endforeach;
            ?>

        </div><!-- .primary-content -->

        <!-- Sidebar -->
        <aside class="sidebar">
            <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
                <?php dynamic_sidebar( 'sidebar-1' ); ?>
            <?php else : ?>
                <!-- Most Popular Stories Widget -->
                <div class="widget">
                    <h3 class="widget-title">سب سے زیادہ پڑھی جانے والی خبریں</h3>
                    <ul class="widget-list">
                        <?php
                        $popular = urdu_news_get_popular_posts( 5 );
                        if ( $popular->have_posts() ) :
                            while ( $popular->have_posts() ) :
                                $popular->the_post();
                        ?>
                            <li class="widget-list-item">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </li>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </ul>
                </div>

                <!-- Editor's Pick Widget -->
                <div class="widget">
                    <h3 class="widget-title">ایڈیٹر کی پسند</h3>
                    <?php
                    $editors_pick = new WP_Query( array(
                        'posts_per_page' => 1,
                        'meta_key'       => 'editors_pick',
                        'meta_value'     => '1',
                    ) );

                    if ( $editors_pick->have_posts() ) :
                        while ( $editors_pick->have_posts() ) :
                            $editors_pick->the_post();
                    ?>
                        <article class="news-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'news-thumbnail', array( 'class' => 'news-card-image' ) ); ?>
                                </a>
                            <?php endif; ?>
                            <div class="news-card-content">
                                <h4 class="news-card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h4>
                                <p class="news-card-excerpt">
                                    <?php echo wp_trim_words( get_the_excerpt(), 15 ); ?>
                                </p>
                            </div>
                        </article>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>

                <!-- Video Gallery Widget -->
                <div class="widget">
                    <h3 class="widget-title">ویڈیو گیلری</h3>
                    <div class="video-grid">
                        <?php
                        $videos = new WP_Query( array(
                            'post_type'      => 'video_short',
                            'posts_per_page' => 2,
                        ) );

                        if ( $videos->have_posts() ) :
                            while ( $videos->have_posts() ) :
                                $videos->the_post();
                        ?>
                            <div class="video-card">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'video-thumbnail', array( 'class' => 'video-thumbnail' ) ); ?>
                                        <div class="video-play-icon">
                                            <i class="fas fa-play"></i>
                                        </div>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </aside>

    </div><!-- .main-content-wrapper -->

</div><!-- .container -->

<?php
get_footer();
