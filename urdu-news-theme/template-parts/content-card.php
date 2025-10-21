<?php
/**
 * Template part for displaying news cards
 *
 * @package Urdu_News_Pro
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'news-card' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php the_permalink(); ?>">
            <?php the_post_thumbnail( 'news-card', array( 'class' => 'news-card-image' ) ); ?>
        </a>
    <?php endif; ?>

    <div class="news-card-content">
        <?php
        $categories = get_the_category();
        if ( ! empty( $categories ) ) :
        ?>
            <span class="news-category"><?php echo esc_html( $categories[0]->name ); ?></span>
        <?php endif; ?>

        <h3 class="news-card-title">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h3>

        <p class="news-card-excerpt">
            <?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?>
        </p>

        <div class="news-meta">
            <span class="post-date">
                <i class="far fa-clock"></i>
                <?php
                printf(
                    '%s پہلے',
                    human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) )
                );
                ?>
            </span>
            <?php if ( get_comments_number() > 0 ) : ?>
                <span class="post-comments">
                    <i class="far fa-comment"></i>
                    <?php echo urdu_news_convert_to_urdu_numbers( get_comments_number() ); ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</article>
