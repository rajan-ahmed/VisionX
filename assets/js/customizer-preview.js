(function($) {
    'use strict';

    // Header background color
    wp.customize('visionx_header_bg', function(value) {
        value.bind(function(newval) {
            $('.site-header').css('background-color', newval);
        });
    });

    // Header text color
    wp.customize('visionx_header_text_color', function(value) {
        value.bind(function(newval) {
            $('.site-header').css('color', newval);
            $('.site-header a, .main-navigation a').css('color', newval);
        });
    });

    // Footer background color
    wp.customize('visionx_footer_bg', function(value) {
        value.bind(function(newval) {
            $('.site-footer').css('background-color', newval);
        });
    });

    // Sticky header
    wp.customize('visionx_sticky_header', function(value) {
        value.bind(function(newval) {
            $('body').toggleClass('sticky-header', newval);
        });
    });

    // Footer text
    wp.customize('visionx_footer_text', function(value) {
        value.bind(function(newval) {
            $('.footer-text p').text(newval);
        });
    });

    // Primary color
    wp.customize('visionx_primary_color', function(value) {
        value.bind(function(newval) {
            $('body').css('--primary-color', newval);
        });
    });

})(jQuery);