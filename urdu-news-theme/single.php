<?php
/**
 * The template for displaying single posts
 *
 * @package Urdu_News_Pro
 */

get_header();
?>

<div class="container">
    <div class="main-content-wrapper" style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem; margin-top: 2rem;">

        <main id="primary" class="site-main">

            <?php
            while ( have_posts() ) :
                the_post();
            ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>
                    <header class="entry-header">
                        <?php
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) :
                        ?>
                            <div class="entry-categories">
                                <?php
                                foreach ( $categories as $category ) :
                                ?>
                                    <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="news-category">
                                        <?php echo esc_html( $category->name ); ?>
                                    </a>
                                <?php
                                endforeach;
                                ?>
                            </div>
                        <?php endif; ?>

                        <h1 class="entry-title"><?php the_title(); ?></h1>

                        <div class="entry-meta">
                            <span class="posted-on">
                                <i class="far fa-calendar"></i>
                                <?php echo get_the_date(); ?>
                            </span>
                            <span class="byline">
                                <i class="far fa-user"></i>
                                <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                                    <?php the_author(); ?>
                                </a>
                            </span>
                            <?php if ( get_comments_number() > 0 ) : ?>
                                <span class="comments-link">
                                    <i class="far fa-comments"></i>
                                    <a href="<?php comments_link(); ?>">
                                        <?php echo urdu_news_convert_to_urdu_numbers( get_comments_number() ); ?> تبصرے
                                    </a>
                                </span>
                            <?php endif; ?>
                        </div>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="entry-featured-image">
                            <?php the_post_thumbnail( 'hero-large' ); ?>
                            <?php if ( get_the_post_thumbnail_caption() ) : ?>
                                <figcaption class="wp-caption-text"><?php echo get_the_post_thumbnail_caption(); ?></figcaption>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content">
                        <?php
                        the_content();

                        wp_link_pages( array(
                            'before' => '<div class="page-links">صفحات: ',
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div>

                    <footer class="entry-footer">
                        <?php
                        $tags = get_the_tags();
                        if ( $tags ) :
                        ?>
                            <div class="post-tags">
                                <i class="fas fa-tags"></i>
                                <?php
                                foreach ( $tags as $tag ) :
                                ?>
                                    <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag">
                                        <?php echo esc_html( $tag->name ); ?>
                                    </a>
                                <?php
                                endforeach;
                                ?>
                            </div>
                        <?php endif; ?>

                        <!-- Share Buttons -->
                        <div class="social-share">
                            <h4>اشتراک کریں:</h4>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( get_permalink() ); ?>"
                               target="_blank"
                               class="share-button facebook"
                               aria-label="Facebook پر شیئر کریں">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( get_permalink() ); ?>&text=<?php echo urlencode( get_the_title() ); ?>"
                               target="_blank"
                               class="share-button twitter"
                               aria-label="Twitter پر شیئر کریں">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://wa.me/?text=<?php echo urlencode( get_the_title() . ' ' . get_permalink() ); ?>"
                               target="_blank"
                               class="share-button whatsapp"
                               aria-label="WhatsApp پر شیئر کریں">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </footer>
                </article>

                <?php
                // Author bio
                if ( get_the_author_meta( 'description' ) ) :
                ?>
                    <div class="author-bio">
                        <div class="author-avatar">
                            <?php echo get_avatar( get_the_author_meta( 'ID' ), 100 ); ?>
                        </div>
                        <div class="author-details">
                            <h3>مصنف: <?php the_author(); ?></h3>
                            <p><?php echo get_the_author_meta( 'description' ); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php
                // Related posts
                $related = new WP_Query( array(
                    'category__in'   => wp_get_post_categories( get_the_ID() ),
                    'post__not_in'   => array( get_the_ID() ),
                    'posts_per_page' => 3,
                ) );

                if ( $related->have_posts() ) :
                ?>
                    <section class="related-posts">
                        <h3>متعلقہ خبریں</h3>
                        <div class="content-grid">
                            <?php
                            while ( $related->have_posts() ) :
                                $related->the_post();
                                get_template_part( 'template-parts/content', 'card' );
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php
                // Comments
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
                ?>

            <?php endwhile; ?>

        </main>

        <aside class="sidebar">
            <?php get_sidebar(); ?>
        </aside>

    </div>
</div>

<?php
get_footer();
