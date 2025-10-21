<?php
/**
 * The main template file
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
                    <?php
                    if ( is_home() && ! is_front_page() ) :
                    ?>
                        <h1 class="page-title"><?php single_post_title(); ?></h1>
                    <?php
                    elseif ( is_search() ) :
                    ?>
                        <h1 class="page-title">
                            تلاش کے نتائج: <?php echo get_search_query(); ?>
                        </h1>
                    <?php
                    endif;
                    ?>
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
                        <?php if ( is_search() ) : ?>
                            <p>آپ کی تلاش کے لیے کوئی نتیجہ نہیں ملا۔ براہ کرم دوسرے کلیدی الفاظ استعمال کریں۔</p>
                            <?php get_search_form(); ?>
                        <?php else : ?>
                            <p>اس وقت کوئی مواد دستیاب نہیں ہے۔</p>
                        <?php endif; ?>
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
