        </main><!-- .site-main -->

        <footer class="site-footer">
            <div class="container">
                <div class="footer-widgets">
                    <?php if (is_active_sidebar('footer-1')): ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar('footer-1'); ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="footer-bottom">
                    <div class="footer-text">
                        <p><?php echo esc_html(get_theme_mod('visionx_footer_text', __('© 2024 VisionX Theme. All rights reserved.', 'visionx'))); ?></p>
                    </div>
                    
                    <?php if (has_nav_menu('footer')): ?>
                        <nav class="footer-navigation">
                            <?php wp_nav_menu(array(
                                'theme_location' => 'footer',
                                'container'      => false,
                                'depth'          => 1
                            )); ?>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        </footer>
    </div><!-- #page -->

    <?php wp_footer(); ?>
</body>
</html>