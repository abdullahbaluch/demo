<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Urdu_News_Pro
 */

get_header();
?>

<div class="container">
    <div class="main-content-wrapper" style="margin: 3rem 0;">

        <main id="primary" class="site-main">

            <section class="error-404 not-found">
                <header class="page-header">
                    <h1 class="page-title">۴۰۴</h1>
                    <h2>صفحہ نہیں ملا</h2>
                </header>

                <div class="page-content" style="max-width: 600px; margin: 0 auto; text-align: center;">
                    <p style="font-size: 1.25rem; margin-bottom: 2rem;">
                        معذرت، جو صفحہ آپ تلاش کر رہے ہیں وہ موجود نہیں ہے۔
                    </p>

                    <!-- Search Form -->
                    <div style="margin-bottom: 3rem;">
                        <h3 style="margin-bottom: 1rem;">تلاش کریں</h3>
                        <?php get_search_form(); ?>
                    </div>

                    <!-- Popular Categories -->
                    <div style="margin-bottom: 3rem;">
                        <h3 style="margin-bottom: 1rem;">مقبول زمرہ جات</h3>
                        <div style="display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center;">
                            <?php
                            $categories = get_categories( array(
                                'orderby' => 'count',
                                'order'   => 'DESC',
                                'number'  => 5,
                            ) );

                            foreach ( $categories as $category ) :
                            ?>
                                <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
                                   class="news-category"
                                   style="display: inline-block;">
                                    <?php echo esc_html( $category->name ); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Latest Posts -->
                    <div>
                        <h3 style="margin-bottom: 1.5rem;">تازہ ترین خبریں</h3>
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

                    <!-- Back to Home Button -->
                    <div style="margin-top: 3rem;">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-read-more">
                            <i class="fas fa-home"></i> ہوم پیج پر واپس جائیں
                        </a>
                    </div>
                </div>

            </section>

        </main>

    </div>
</div>

<?php
get_footer();
