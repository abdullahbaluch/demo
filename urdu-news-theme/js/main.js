/**
 * Main JavaScript for Urdu News Pro Theme
 */

(function($) {
    'use strict';

    // Document ready
    $(document).ready(function() {

        /**
         * Mobile Menu Toggle
         */
        $('.mobile-menu-toggle').on('click', function() {
            var $menu = $('.nav-menu');
            var isExpanded = $(this).attr('aria-expanded') === 'true';

            $menu.toggleClass('active');
            $(this).attr('aria-expanded', !isExpanded);

            // Toggle icon
            var icon = $(this).find('i');
            if (icon.hasClass('fa-bars')) {
                icon.removeClass('fa-bars').addClass('fa-times');
            } else {
                icon.removeClass('fa-times').addClass('fa-bars');
            }
        });

        /**
         * Dark/Light Theme Toggle
         */
        const themeToggle = $('#theme-toggle');
        const currentTheme = localStorage.getItem('theme') || 'light';

        // Set initial theme
        if (currentTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            themeToggle.find('i').removeClass('fa-moon').addClass('fa-sun');
        }

        themeToggle.on('click', function() {
            const theme = document.documentElement.getAttribute('data-theme');
            const icon = $(this).find('i');

            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
                icon.removeClass('fa-sun').addClass('fa-moon');
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                icon.removeClass('fa-moon').addClass('fa-sun');
            }
        });

        /**
         * Smooth Scroll for Anchor Links
         */
        $('a[href*="#"]:not([href="#"])').on('click', function() {
            if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') &&
                location.hostname === this.hostname) {
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');

                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 1000);
                    return false;
                }
            }
        });

        /**
         * Sticky Navigation
         */
        var navOffset = $('.main-navigation').offset();
        if (navOffset) {
            $(window).on('scroll', function() {
                if ($(window).scrollTop() > navOffset.top) {
                    $('.main-navigation').addClass('sticky-nav');
                } else {
                    $('.main-navigation').removeClass('sticky-nav');
                }
            });
        }

        /**
         * Search Bar Focus Animation
         */
        $('.search-field').on('focus', function() {
            $(this).parent('.search-bar').addClass('focused');
        }).on('blur', function() {
            $(this).parent('.search-bar').removeClass('focused');
        });

        /**
         * Breaking News Ticker Animation
         */
        function initBreakingTicker() {
            var ticker = $('.ticker-content');
            if (ticker.length) {
                // Clone ticker content for seamless loop
                var clone = ticker.clone();
                ticker.parent().append(clone);
            }
        }
        initBreakingTicker();

        /**
         * Live News Feed Auto-Update
         */
        function updateLiveFeeds() {
            if ($('#live-feed-container').length) {
                $.ajax({
                    url: urduNewsData.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: 'get_live_feeds',
                        nonce: urduNewsData.nonce
                    },
                    success: function(response) {
                        if (response.success && response.data) {
                            var feedsHtml = '';
                            response.data.forEach(function(feed) {
                                feedsHtml += '<div class="live-feed-item">';
                                feedsHtml += '<span class="feed-timestamp">' + feed.timestamp + ' پہلے</span>';
                                feedsHtml += '<p class="feed-text">';
                                feedsHtml += '<a href="' + feed.url + '">' + feed.title + '</a>';
                                feedsHtml += '</p></div>';
                            });
                            $('#live-feed-container').html(feedsHtml);
                        }
                    }
                });
            }
        }

        // Update live feeds every 30 seconds
        if ($('#live-feed-container').length) {
            setInterval(updateLiveFeeds, 30000);
        }

        /**
         * Lazy Loading Images
         */
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.add('loaded');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(function(img) {
                imageObserver.observe(img);
            });
        }

        /**
         * News Card Hover Effects
         */
        $('.news-card').hover(
            function() {
                $(this).find('.news-card-image').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.news-card-image').css('transform', 'scale(1)');
            }
        );

        /**
         * Video Play Button
         */
        $('.video-card').on('click', function() {
            var videoUrl = $(this).data('video-url');
            if (videoUrl) {
                window.location.href = videoUrl;
            }
        });

        /**
         * Social Share Buttons
         */
        $('.social-share a').on('click', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var width = 600;
            var height = 400;
            var left = (screen.width - width) / 2;
            var top = (screen.height - height) / 2;

            window.open(
                url,
                'share',
                'width=' + width + ',height=' + height + ',left=' + left + ',top=' + top
            );
        });

        /**
         * Read Progress Bar
         */
        function updateReadProgress() {
            var scrollTop = $(window).scrollTop();
            var docHeight = $(document).height();
            var winHeight = $(window).height();
            var scrollPercent = (scrollTop) / (docHeight - winHeight);
            var scrollPercentRounded = Math.round(scrollPercent * 100);

            $('#read-progress').css('width', scrollPercentRounded + '%');
        }

        if ($('.single-post').length) {
            // Add progress bar
            $('body').prepend('<div id="read-progress" style="position:fixed;top:0;left:0;height:3px;background:linear-gradient(90deg, var(--primary-color), var(--secondary-color));z-index:9999;width:0;transition:width 0.3s;"></div>');

            $(window).on('scroll', updateReadProgress);
        }

        /**
         * Comment Form Enhancement
         */
        $('.comment-form').on('submit', function() {
            $(this).find('input[type="submit"]').prop('disabled', true).val('جاری ہے...');
        });

        /**
         * Dropdown Menu Enhancement
         */
        $('.nav-item').hover(
            function() {
                $(this).find('.sub-menu').stop(true, true).slideDown(200);
            },
            function() {
                $(this).find('.sub-menu').stop(true, true).slideUp(200);
            }
        );

        // Mobile dropdown toggle
        $('.nav-item > a').on('click', function(e) {
            if ($(window).width() <= 768) {
                if ($(this).next('.sub-menu').length) {
                    e.preventDefault();
                    $(this).next('.sub-menu').slideToggle(200);
                }
            }
        });

        /**
         * Back to Top Button
         */
        $('body').append('<button id="back-to-top" style="display:none;position:fixed;bottom:30px;left:30px;width:50px;height:50px;background:var(--primary-color);color:#fff;border:none;border-radius:50%;cursor:pointer;z-index:999;box-shadow:var(--shadow-lg);transition:all 0.3s;"><i class="fas fa-arrow-up"></i></button>');

        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 300) {
                $('#back-to-top').fadeIn();
            } else {
                $('#back-to-top').fadeOut();
            }
        });

        $('#back-to-top').on('click', function() {
            $('html, body').animate({ scrollTop: 0 }, 800);
        });

        /**
         * Initialize Tooltips (if using Bootstrap or similar)
         */
        if (typeof $().tooltip === 'function') {
            $('[data-toggle="tooltip"]').tooltip();
        }

        /**
         * Print Button
         */
        $('.print-article').on('click', function(e) {
            e.preventDefault();
            window.print();
        });

        /**
         * Font Size Adjuster
         */
        let currentFontSize = 16;
        $('.font-increase').on('click', function() {
            if (currentFontSize < 24) {
                currentFontSize += 2;
                $('body').css('font-size', currentFontSize + 'px');
            }
        });

        $('.font-decrease').on('click', function() {
            if (currentFontSize > 12) {
                currentFontSize -= 2;
                $('body').css('font-size', currentFontSize + 'px');
            }
        });

        /**
         * Copy Link to Clipboard
         */
        $('.copy-link').on('click', function(e) {
            e.preventDefault();
            var url = window.location.href;
            navigator.clipboard.writeText(url).then(function() {
                alert('لنک کاپی ہو گیا!');
            });
        });

        /**
         * Newsletter Form
         */
        $('.newsletter-form').on('submit', function(e) {
            e.preventDefault();
            var email = $(this).find('input[type="email"]').val();

            $.ajax({
                url: urduNewsData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'subscribe_newsletter',
                    email: email,
                    nonce: urduNewsData.nonce
                },
                success: function(response) {
                    if (response.success) {
                        alert('آپ نے کامیابی سے سبسکرائب کر لیا!');
                        $('.newsletter-form')[0].reset();
                    } else {
                        alert('خرابی! براہ کرم دوبارہ کوشش کریں۔');
                    }
                }
            });
        });

    });

    /**
     * Window Load Events
     */
    $(window).on('load', function() {
        // Hide loading spinner
        $('.page-loader').fadeOut();

        // Refresh any masonry layouts
        if (typeof $.fn.masonry === 'function') {
            $('.content-grid').masonry({
                itemSelector: '.news-card',
                columnWidth: '.news-card',
                percentPosition: true
            });
        }
    });

})(jQuery);
