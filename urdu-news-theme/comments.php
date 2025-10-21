<?php
/**
 * The template for displaying comments
 *
 * @package Urdu_News_Pro
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title">
            <?php
            $comment_count = get_comments_number();
            if ( '1' === $comment_count ) {
                echo urdu_news_convert_to_urdu_numbers( $comment_count ) . ' تبصرہ';
            } else {
                echo urdu_news_convert_to_urdu_numbers( $comment_count ) . ' تبصرے';
            }
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 60,
                'callback'    => 'urdu_news_comment',
            ) );
            ?>
        </ol>

        <?php
        the_comments_navigation( array(
            'prev_text' => '← پچھلے تبصرے',
            'next_text' => 'اگلے تبصرے →',
        ) );
        ?>

    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
        <p class="no-comments">تبصرے بند ہیں۔</p>
    <?php endif; ?>

    <?php
    comment_form( array(
        'title_reply'          => 'اپنا تبصرہ لکھیں',
        'title_reply_to'       => '%s کو جواب دیں',
        'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
        'title_reply_after'    => '</h3>',
        'cancel_reply_link'    => 'منسوخ کریں',
        'label_submit'         => 'تبصرہ بھیجیں',
        'submit_button'        => '<input name="%1$s" type="submit" id="%2$s" class="%3$s" value="%4$s" />',
        'comment_field'        => '<p class="comment-form-comment"><label for="comment">تبصرہ <span class="required">*</span></label><textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" required="required"></textarea></p>',
        'fields'               => array(
            'author' => '<p class="comment-form-author"><label for="author">نام <span class="required">*</span></label> <input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" maxlength="245" required="required" /></p>',
            'email'  => '<p class="comment-form-email"><label for="email">ای میل <span class="required">*</span></label> <input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30" maxlength="100" aria-describedby="email-notes" required="required" /></p>',
            'url'    => '<p class="comment-form-url"><label for="url">ویب سائٹ</label> <input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" maxlength="200" /></p>',
        ),
        'comment_notes_before' => '<p class="comment-notes"><span id="email-notes">آپ کا ای میل ایڈریس شائع نہیں کیا جائے گا۔</span> ضروری فیلڈز <span class="required">*</span> سے نشان زد ہیں۔</p>',
        'comment_notes_after'  => '',
    ) );
    ?>

</div>
