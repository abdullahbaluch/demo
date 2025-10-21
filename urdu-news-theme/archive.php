<?php
/**
 * The template for displaying archive pages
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
                    the_archive_title( '<h1 class="page-title">', '</h1>' );
                    the_archive_description( '<div class="archive-description">', '</div>' );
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
                        <p>اس آرکائیو میں کوئی مواد دستیاب نہیں ہے۔</p>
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
