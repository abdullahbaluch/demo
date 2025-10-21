<?php
/**
 * The template for displaying search results pages
 *
 * @package Urdu_News_Pro
 */

get_header();
?>

<div class="container">
    <div class="main-content-wrapper" style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem; margin-top: 2rem;">

        <main id="primary" class="site-main">

            <?php if ( have_posts() ) : ?>

                <header class="page-header">
                    <h1 class="page-title">
                        تلاش کے نتائج: "<?php echo get_search_query(); ?>"
                    </h1>
                    <p style="color: var(--text-secondary);">
                        <?php
                        global $wp_query;
                        $total = $wp_query->found_posts;
                        echo urdu_news_convert_to_urdu_numbers( $total );
                        echo ' نتائج ملے';
                        ?>
                    </p>
                </header>

                <div class="content-grid">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        get_template_part( 'template-parts/content', 'card' );
                    endwhile;
                    ?>
                </div>

                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '← پچھلا',
                    'next_text' => 'اگلا →',
                ) );
                ?>

            <?php else : ?>

                <section class="no-results not-found">
                    <header class="page-header">
                        <h1 class="page-title">کوئی نتیجہ نہیں ملا</h1>
                    </header>

                    <div class="page-content">
                        <p>آپ کی تلاش "<?php echo get_search_query(); ?>" کے لیے کوئی نتیجہ نہیں ملا۔</p>
                        <p>براہ کرم دوسرے کلیدی الفاظ استعمال کریں:</p>

                        <div style="margin: 2rem 0;">
                            <?php get_search_form(); ?>
                        </div>

                        <h3 style="margin-top: 3rem; margin-bottom: 1rem;">تجاویز:</h3>
                        <ul style="list-style: disc; margin-right: 2rem; line-height: 2;">
                            <li>اپنی ہجے چیک کریں</li>
                            <li>مختلف کلیدی الفاظ آزمائیں</li>
                            <li>زیادہ عام الفاظ استعمال کریں</li>
                            <li>کم الفاظ استعمال کریں</li>
                        </ul>

                        <h3 style="margin-top: 3rem; margin-bottom: 1rem;">مقبول زمرہ جات</h3>
                        <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                            <?php
                            $categories = get_categories( array(
                                'orderby' => 'count',
                                'order'   => 'DESC',
                                'number'  => 8,
                            ) );

                            foreach ( $categories as $category ) :
                            ?>
                                <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
                                   class="news-category">
                                    <?php echo esc_html( $category->name ); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>

                        <h3 style="margin-top: 3rem; margin-bottom: 1.5rem;">تازہ ترین خبریں</h3>
                        <div class="content-grid">
                            <?php
                            $latest = new WP_Query( array(
                                'posts_per_page' => 3,
                                'orderby'        => 'date',
                                'order'          => 'DESC',
                            ) );

                            if ( $latest->have_posts() ) :
                                while ( $latest->have_posts() ) :
                                    $latest->the_post();
                                    get_template_part( 'template-parts/content', 'card' );
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                    </div>
                </section>

            <?php endif; ?>

        </main>

        <aside class="sidebar">
            <?php get_sidebar(); ?>
        </aside>

    </div>
</div>

<?php
get_footer();
