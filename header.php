<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <header class="site-header">
        <div class="container">
            <div class="header-inner">
                <div class="site-branding">
                    <?php if (has_custom_logo()): ?>
                        <div class="site-logo">
                            <?php the_custom_logo(); ?>
                        </div>
                    <?php else: ?>
                        <h1 class="site-title">
                            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                <?php bloginfo('name'); ?>
                            </a>
                        </h1>
                        <?php if (get_bloginfo('description')): ?>
                            <p class="site-description"><?php bloginfo('description'); ?></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <nav class="main-navigation" aria-label="<?php esc_attr_e('Main Navigation', 'visionx'); ?>">
                    <?php wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'nav-menu',
                        'fallback_cb'    => false,
                        'depth'          => 3
                    )); ?>
                </nav>

                <div class="header-actions">
                    <button class="menu-toggle" aria-label="<?php esc_attr_e('Toggle mobile menu', 'visionx'); ?>">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="mobile-menu">
        <div class="mobile-menu-inner">
            <button class="mobile-close" aria-label="<?php esc_attr_e('Close mobile menu', 'visionx'); ?>">
                <i class="fas fa-times"></i>
            </button>
            <?php wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'mobile-nav',
                'fallback_cb'    => false
            )); ?>
        </div>
    </div>

    <main class="site-main">