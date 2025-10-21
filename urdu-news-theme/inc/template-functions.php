<?php
/**
 * Template Functions
 *
 * @package Urdu_News_Pro
 */

/**
 * Default menu fallback
 */
function urdu_news_default_menu() {
    ?>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link">ہوم</a>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/live-news' ) ); ?>" class="nav-link">لائیو نیوز</a>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/regional' ) ); ?>" class="nav-link">علاقائی خبریں</a>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/international' ) ); ?>" class="nav-link">بین الاقوامی خبریں</a>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/investigative' ) ); ?>" class="nav-link">تحقیقاتی صحافت</a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">شہری صحافت</a>
            <ul class="sub-menu">
                <li><a href="<?php echo esc_url( home_url( '/citizen-news' ) ); ?>" class="nav-link">تحریری خبریں</a></li>
                <li><a href="<?php echo esc_url( home_url( '/video-shorts' ) ); ?>" class="nav-link">ویڈیو شارٹس</a></li>
            </ul>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">آراء</a>
            <ul class="sub-menu">
                <li><a href="<?php echo esc_url( home_url( '/op-ed' ) ); ?>" class="nav-link">کالم</a></li>
                <li><a href="<?php echo esc_url( home_url( '/editorial' ) ); ?>" class="nav-link">اداریہ</a></li>
            </ul>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/sports' ) ); ?>" class="nav-link">کھیل</a>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/art' ) ); ?>" class="nav-link">فن</a>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/tech' ) ); ?>" class="nav-link">ٹیک</a>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/finance' ) ); ?>" class="nav-link">فنانس</a>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/more' ) ); ?>" class="nav-link">مزید</a>
        </li>
    </ul>
    <?php
}

/**
 * Custom pagination
 */
function urdu_news_pagination() {
    global $wp_query;

    if ( $wp_query->max_num_pages <= 1 ) {
        return;
    }

    $big = 999999999;

    $args = array(
        'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
        'format'    => '?paged=%#%',
        'current'   => max( 1, get_query_var( 'paged' ) ),
        'total'     => $wp_query->max_num_pages,
        'prev_text' => '← پچھلا',
        'next_text' => 'اگلا →',
    );

    echo '<nav class="pagination">';
    echo paginate_links( $args );
    echo '</nav>';
}

/**
 * Add custom classes to body
 */
function urdu_news_custom_body_class( $classes ) {
    // Add page slug
    if ( is_singular() ) {
        global $post;
        $classes[] = 'page-' . $post->post_name;
    }

    // Add category slug
    if ( is_category() ) {
        $classes[] = 'category-' . get_query_var( 'category_name' );
    }

    return $classes;
}
add_filter( 'body_class', 'urdu_news_custom_body_class' );

/**
 * Add custom classes to post
 */
function urdu_news_post_classes( $classes ) {
    // Add has-thumbnail class
    if ( has_post_thumbnail() ) {
        $classes[] = 'has-thumbnail';
    }

    // Add sticky class
    if ( is_sticky() ) {
        $classes[] = 'sticky-post';
    }

    return $classes;
}
add_filter( 'post_class', 'urdu_news_post_classes' );

/**
 * Custom comments callback
 */
function urdu_news_comment( $comment, $args, $depth ) {
    ?>
    <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
        <article class="comment-body">
            <footer class="comment-meta">
                <div class="comment-author vcard">
                    <?php echo get_avatar( $comment, 60 ); ?>
                    <b class="fn"><?php echo get_comment_author_link(); ?></b>
                    <span class="says">کہتے ہیں:</span>
                </div>

                <div class="comment-metadata">
                    <a href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>">
                        <time datetime="<?php comment_time( 'c' ); ?>">
                            <?php
                            printf(
                                '%s پہلے',
                                human_time_diff( get_comment_time( 'U' ), current_time( 'timestamp' ) )
                            );
                            ?>
                        </time>
                    </a>
                </div>
            </footer>

            <div class="comment-content">
                <?php comment_text(); ?>
            </div>

            <div class="comment-reply">
                <?php
                comment_reply_link( array_merge( $args, array(
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'reply_text' => 'جواب دیں',
                ) ) );
                ?>
            </div>
        </article>
    <?php
}

/**
 * Get reading time
 */
function urdu_news_reading_time() {
    $content = get_post_field( 'post_content', get_the_ID() );
    $word_count = str_word_count( strip_tags( $content ) );
    $reading_time = ceil( $word_count / 200 );

    return urdu_news_convert_to_urdu_numbers( $reading_time ) . ' منٹ پڑھیں';
}

/**
 * Get view count
 */
function urdu_news_get_post_views( $post_id ) {
    $count_key = 'post_views_count';
    $count = get_post_meta( $post_id, $count_key, true );

    if ( $count == '' ) {
        delete_post_meta( $post_id, $count_key );
        add_post_meta( $post_id, $count_key, '0' );
        return '0';
    }

    return $count;
}

/**
 * Set post views
 */
function urdu_news_set_post_views( $post_id ) {
    $count_key = 'post_views_count';
    $count = get_post_meta( $post_id, $count_key, true );

    if ( $count == '' ) {
        $count = 0;
        delete_post_meta( $post_id, $count_key );
        add_post_meta( $post_id, $count_key, '0' );
    } else {
        $count++;
        update_post_meta( $post_id, $count_key, $count );
    }
}

/**
 * Track post views
 */
function urdu_news_track_post_views( $post_id ) {
    if ( ! is_single() ) {
        return;
    }

    if ( empty( $post_id ) ) {
        global $post;
        $post_id = $post->ID;
    }

    urdu_news_set_post_views( $post_id );
}
add_action( 'wp_head', 'urdu_news_track_post_views' );

/**
 * Breadcrumbs
 */
function urdu_news_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    echo '<nav class="breadcrumbs">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">ہوم</a>';

    if ( is_category() || is_single() ) {
        echo ' / ';
        the_category( ', ' );

        if ( is_single() ) {
            echo ' / ';
            the_title();
        }
    } elseif ( is_page() ) {
        echo ' / ';
        the_title();
    } elseif ( is_search() ) {
        echo ' / تلاش کے نتائج: ' . get_search_query();
    } elseif ( is_404() ) {
        echo ' / صفحہ نہیں ملا';
    }

    echo '</nav>';
}

/**
 * Get social share count
 */
function urdu_news_get_share_count( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    $count_key = 'share_count';
    $count = get_post_meta( $post_id, $count_key, true );

    if ( $count == '' ) {
        return 0;
    }

    return $count;
}

/**
 * Custom search form
 */
function urdu_news_search_form( $form ) {
    $form = '<form role="search" method="get" class="search-form" action="' . esc_url( home_url( '/' ) ) . '">
        <input type="search" class="search-field" placeholder="تلاش کریں..." value="' . get_search_query() . '" name="s" />
        <button type="submit" class="search-submit"><i class="fas fa-search"></i></button>
    </form>';

    return $form;
}
add_filter( 'get_search_form', 'urdu_news_search_form' );
