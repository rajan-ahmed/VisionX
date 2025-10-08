<?php
/**
 * VisionX Theme Functions
 * Secure and optimized version
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Theme Constants
define('VISIONX_VERSION', '2.0.0');
define('VISIONX_TEMPLATE_DIR', get_template_directory());
define('VISIONX_TEMPLATE_URI', get_template_directory_uri());

class VisionX_Theme {
    
    public function __construct() {
        add_action('after_setup_theme', array($this, 'theme_setup'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('widgets_init', array($this, 'widgets_init'));
        add_action('customize_register', array($this, 'customize_register'));
        add_action('wp_head', array($this, 'customizer_css'));
        add_action('customize_preview_init', array($this, 'customizer_live_preview'));
    }
    
    // Theme Setup
    public function theme_setup() {
        load_theme_textdomain('visionx', VISIONX_TEMPLATE_DIR . '/languages');

        // Elementor & Gutenberg Compatibility
        add_theme_support('align-wide');
        add_theme_support('responsive-embeds');
        add_theme_support('wp-block-styles');
        add_theme_support('editor-styles');
        add_editor_style('assets/css/editor-style.css');

        
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('custom-logo', array(
            'height'      => 80,
            'width'       => 250,
            'flex-height' => true,
            'flex-width'  => true,
        ));
        add_theme_support('custom-background');
        add_theme_support('automatic-feed-links');
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption'
        ));
        add_theme_support('customize-selective-refresh-widgets');
        add_theme_support('align-wide');
        add_theme_support('editor-styles');
        add_editor_style('editor-style.css');
        add_theme_support('responsive-embeds');
        add_theme_support('wp-block-styles');

        // Image sizes
        add_image_size('visionx-blog', 800, 500, true);
        add_image_size('visionx-thumbnail', 400, 300, true);

        // Register menus
        register_nav_menus(array(
            'primary' => __('Primary Menu', 'visionx'),
            'footer'  => __('Footer Menu', 'visionx'),
        ));
    }
    
    // Enqueue Scripts & Styles
    public function enqueue_scripts() {
        // Styles
        wp_enqueue_style('visionx-google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap', array(), null);
        wp_enqueue_style('visionx-main', VISIONX_TEMPLATE_URI . '/assets/css/main.css', array(), VISIONX_VERSION);
        wp_enqueue_style('visionx-responsive', VISIONX_TEMPLATE_URI . '/assets/css/responsive.css', array(), VISIONX_VERSION);
        wp_enqueue_style('fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', array(), '6.5.0');

        // Scripts
        wp_enqueue_script('visionx-main', VISIONX_TEMPLATE_URI . '/assets/js/main.js', array('jquery'), VISIONX_VERSION, true);
        
        // Localize script for AJAX
        wp_localize_script('visionx-main', 'visionx_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('visionx_nonce')
        ));
    }
    
    // Widgets
    public function widgets_init() {
        register_sidebar(array(
            'name'          => __('Main Sidebar', 'visionx'),
            'id'            => 'sidebar-1',
            'description'   => __('Widgets in this area will be shown in the sidebar.', 'visionx'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ));
        
        register_sidebar(array(
            'name'          => __('Footer Widget 1', 'visionx'),
            'id'            => 'footer-1',
            'description'   => __('Widgets in this area will be shown in the footer.', 'visionx'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ));
    }
    
    // Customizer
    public function customize_register($wp_customize) {
        // Remove default sections
        $wp_customize->remove_section('colors');
        $wp_customize->remove_section('background_image');
        
        // Header Section
        $wp_customize->add_section('visionx_header', array(
            'title'    => __('Header Settings', 'visionx'),
            'priority' => 30,
        ));
        
        // Header Background
        $wp_customize->add_setting('visionx_header_bg', array(
            'default'           => '#ffffff',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visionx_header_bg', array(
            'label'    => __('Header Background', 'visionx'),
            'section'  => 'visionx_header',
            'settings' => 'visionx_header_bg',
        )));
        
        // Header Text Color
        $wp_customize->add_setting('visionx_header_text_color', array(
            'default'           => '#333333',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visionx_header_text_color', array(
            'label'    => __('Header Text Color', 'visionx'),
            'section'  => 'visionx_header',
            'settings' => 'visionx_header_text_color',
        )));
        
        // Sticky Header
        $wp_customize->add_setting('visionx_sticky_header', array(
            'default'           => true,
            'sanitize_callback' => 'wp_validate_boolean',
            'transport'         => 'postMessage',
        ));
        $wp_customize->add_control('visionx_sticky_header', array(
            'label'    => __('Enable Sticky Header', 'visionx'),
            'section'  => 'visionx_header',
            'settings' => 'visionx_sticky_header',
            'type'     => 'checkbox',
        ));
        
        // Footer Section
        $wp_customize->add_section('visionx_footer', array(
            'title'    => __('Footer Settings', 'visionx'),
            'priority' => 40,
        ));
        
        // Footer Background
        $wp_customize->add_setting('visionx_footer_bg', array(
            'default'           => '#1a1a1a',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visionx_footer_bg', array(
            'label'    => __('Footer Background', 'visionx'),
            'section'  => 'visionx_footer',
            'settings' => 'visionx_footer_bg',
        )));
        
        // Footer Text
        $wp_customize->add_setting('visionx_footer_text', array(
            'default'           => __('© 2024 VisionX Theme. All rights reserved.', 'visionx'),
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'postMessage',
        ));
        $wp_customize->add_control('visionx_footer_text', array(
            'label'    => __('Footer Text', 'visionx'),
            'section'  => 'visionx_footer',
            'settings' => 'visionx_footer_text',
            'type'     => 'text',
        ));
        
        // Additional Settings Section
        $wp_customize->add_section('visionx_additional', array(
            'title'    => __('Additional Settings', 'visionx'),
            'priority' => 50,
        ));
        
        // Primary Color
        $wp_customize->add_setting('visionx_primary_color', array(
            'default'           => '#2563eb',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visionx_primary_color', array(
            'label'    => __('Primary Color', 'visionx'),
            'section'  => 'visionx_additional',
            'settings' => 'visionx_primary_color',
        )));
    }
    
    // Customizer CSS
    public function customizer_css() {
        ?>
        <style type="text/css" id="visionx-custom-css">
            :root {
                --primary-color: <?php echo esc_attr(get_theme_mod('visionx_primary_color', '#2563eb')); ?>;
            }
            
            .site-header {
                background-color: <?php echo esc_attr(get_theme_mod('visionx_header_bg', '#ffffff')); ?> !important;
                color: <?php echo esc_attr(get_theme_mod('visionx_header_text_color', '#333333')); ?> !important;
            }
            
            .site-header a,
            .main-navigation a {
                color: <?php echo esc_attr(get_theme_mod('visionx_header_text_color', '#333333')); ?> !important;
            }
            
            .site-footer {
                background-color: <?php echo esc_attr(get_theme_mod('visionx_footer_bg', '#1a1a1a')); ?> !important;
            }
            
            <?php if (get_theme_mod('visionx_sticky_header', true)): ?>
            .site-header {
                position: sticky;
                top: 0;
                z-index: 1000;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            <?php endif; ?>
        </style>
        <?php
    }
    
    // Customizer Live Preview
    public function customizer_live_preview() {
        wp_enqueue_script(
            'visionx-customizer-preview',
            VISIONX_TEMPLATE_URI . '/assets/js/customizer-preview.js',
            array('jquery', 'customize-preview'),
            VISIONX_VERSION,
            true
        );
    }
}

// Initialize the theme
new VisionX_Theme();

// Additional functions
function visionx_social_icons() {
    $socials = array(
        'facebook'  => array('icon' => 'fab fa-facebook-f', 'label' => 'Facebook'),
        'twitter'   => array('icon' => 'fab fa-twitter', 'label' => 'Twitter'),
        'instagram' => array('icon' => 'fab fa-instagram', 'label' => 'Instagram'),
        'linkedin'  => array('icon' => 'fab fa-linkedin-in', 'label' => 'LinkedIn'),
        'youtube'   => array('icon' => 'fab fa-youtube', 'label' => 'YouTube')
    );
    
    $output = '<div class="social-icons">';
    foreach ($socials as $platform => $data) {
        $url = get_theme_mod("visionx_{$platform}_url");
        if ($url) {
            $output .= sprintf(
                '<a href="%s" target="_blank" rel="noopener" aria-label="%s"><i class="%s"></i></a>',
                esc_url($url),
                esc_attr($data['label']),
                esc_attr($data['icon'])
            );
        }
    }
    $output .= '</div>';
    
    return $output;
}

// Add read more link to excerpts
function visionx_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'visionx_excerpt_more');

function visionx_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'visionx_excerpt_length');

// Ensure Elementor Compatibility
add_action('after_switch_theme', function() {
    update_option('elementor_experiment-e_dom_optimization', 'inactive');
});

add_action('elementor/theme/register_locations', function($elementor_theme_manager) {
    $elementor_theme_manager->register_all_core_location();
});


?>