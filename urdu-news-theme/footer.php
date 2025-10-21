    </div><!-- #content -->

    <!-- Site Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <!-- Footer Section 1 -->
                <div class="footer-section">
                    <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                        <?php dynamic_sidebar( 'footer-1' ); ?>
                    <?php else : ?>
                        <h3>ہمارے بارے میں</h3>
                        <p>
                            <?php
                            $tagline = get_theme_mod( 'site_tagline_urdu', 'آپ کی ہر خبر، ہر پل کی اطلاع' );
                            echo esc_html( $tagline );
                            ?>
                        </p>
                        <p>ہم آپ کو تازہ ترین اور معتبر خبریں فراہم کرنے کے لیے کوشاں ہیں۔</p>
                    <?php endif; ?>
                </div>

                <!-- Footer Section 2 -->
                <div class="footer-section">
                    <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                        <?php dynamic_sidebar( 'footer-2' ); ?>
                    <?php else : ?>
                        <h3>اہم صفحات</h3>
                        <ul class="footer-links">
                            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ہوم</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/live-news' ) ); ?>">لائیو نیوز</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/regional' ) ); ?>">علاقائی خبریں</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/international' ) ); ?>">بین الاقوامی</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/investigative' ) ); ?>">تحقیقاتی صحافت</a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Footer Section 3 -->
                <div class="footer-section">
                    <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                        <?php dynamic_sidebar( 'footer-3' ); ?>
                    <?php else : ?>
                        <h3>سیکشنز</h3>
                        <ul class="footer-links">
                            <li><a href="<?php echo esc_url( home_url( '/opinion' ) ); ?>">آراء</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/sports' ) ); ?>">کھیل</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/art' ) ); ?>">فن</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/tech' ) ); ?>">ٹیک</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/finance' ) ); ?>">فنانس</a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Footer Section 4 -->
                <div class="footer-section">
                    <?php if ( is_active_sidebar( 'footer-4' ) ) : ?>
                        <?php dynamic_sidebar( 'footer-4' ); ?>
                    <?php else : ?>
                        <h3>رابطہ</h3>
                        <ul class="footer-links">
                            <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">ہم سے رابطہ کریں</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">ہمارے بارے میں</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">پرائیویسی پالیسی</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/terms' ) ); ?>">استعمال کی شرائط</a></li>
                            <li><a href="<?php echo esc_url( get_bloginfo( 'rss2_url' ) ); ?>">RSS فیڈ</a></li>
                        </ul>

                        <!-- Social Media Links -->
                        <div class="social-media-icons" style="margin-top: 1rem;">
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
                    <?php endif; ?>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p>
                    &copy; <?php echo urdu_news_convert_to_urdu_numbers( date( 'Y' ) ); ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                    - تمام حقوق محفوظ ہیں
                </p>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'menu_class'     => 'footer-menu',
                    'container'      => 'nav',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ) );
                ?>
            </div>
        </div>
    </footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
