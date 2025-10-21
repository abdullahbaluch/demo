/**
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */

( function( $ ) {
    'use strict';

    // Site title
    wp.customize( 'blogname', function( value ) {
        value.bind( function( to ) {
            $( '.site-title a' ).text( to );
        } );
    } );

    // Site description
    wp.customize( 'blogdescription', function( value ) {
        value.bind( function( to ) {
            $( '.site-tagline' ).text( to );
        } );
    } );

    // Site tagline (Urdu)
    wp.customize( 'site_tagline_urdu', function( value ) {
        value.bind( function( to ) {
            $( '.site-tagline' ).text( to );
        } );
    } );

    // Primary Color
    wp.customize( 'primary_color', function( value ) {
        value.bind( function( to ) {
            $( ':root' ).css( '--primary-color', to );
        } );
    } );

    // Secondary Color
    wp.customize( 'secondary_color', function( value ) {
        value.bind( function( to ) {
            $( ':root' ).css( '--secondary-color', to );
        } );
    } );

    // Accent Color
    wp.customize( 'accent_color', function( value ) {
        value.bind( function( to ) {
            $( ':root' ).css( '--accent-color', to );
        } );
    } );

    // Heading Font
    wp.customize( 'heading_font', function( value ) {
        value.bind( function( to ) {
            $( ':root' ).css( '--font-heading', '"' + to + '", serif' );
        } );
    } );

    // Body Font
    wp.customize( 'body_font', function( value ) {
        value.bind( function( to ) {
            $( ':root' ).css( '--font-body', '"' + to + '", serif' );
        } );
    } );

    // Base Font Size
    wp.customize( 'base_font_size', function( value ) {
        value.bind( function( to ) {
            $( 'html' ).css( 'font-size', to + 'px' );
        } );
    } );

    // Container Width
    wp.customize( 'container_width', function( value ) {
        value.bind( function( to ) {
            $( '.container' ).css( 'max-width', to + 'px' );
        } );
    } );

    // Sidebar Position
    wp.customize( 'sidebar_position', function( value ) {
        value.bind( function( to ) {
            if ( to === 'right' ) {
                $( '.main-content-wrapper' ).css( 'grid-template-columns', '350px 1fr' );
            } else {
                $( '.main-content-wrapper' ).css( 'grid-template-columns', '1fr 350px' );
            }
        } );
    } );

    // Show Date
    wp.customize( 'show_date', function( value ) {
        value.bind( function( to ) {
            if ( to ) {
                $( '.datetime' ).show();
            } else {
                $( '.datetime' ).hide();
            }
        } );
    } );

    // Show Hijri Date
    wp.customize( 'show_hijri_date', function( value ) {
        value.bind( function( to ) {
            if ( to ) {
                $( '.datetime-item.islamic' ).show();
            } else {
                $( '.datetime-item.islamic' ).hide();
            }
        } );
    } );

    // Show Breaking News Ticker
    wp.customize( 'show_breaking_ticker', function( value ) {
        value.bind( function( to ) {
            if ( to ) {
                $( '.breaking-news-ticker' ).show();
            } else {
                $( '.breaking-news-ticker' ).hide();
            }
        } );
    } );

    // Enable Dark Mode
    wp.customize( 'enable_dark_mode', function( value ) {
        value.bind( function( to ) {
            if ( to ) {
                $( '.theme-toggle' ).show();
            } else {
                $( '.theme-toggle' ).hide();
            }
        } );
    } );

} )( jQuery );
