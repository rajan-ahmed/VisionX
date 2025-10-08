<?php get_header(); ?>

<section class="content-section">
    <div class="container">
        <div class="content-grid">
            <div class="main-content">
                <?php if (have_posts()): ?>
                    <div class="posts-grid">
                        <?php while (have_posts()): the_post(); ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                                <?php if (has_post_thumbnail()): ?>
                                    <div class="post-thumbnail">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('visionx-blog'); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="post-content">
                                    <header class="post-header">
                                        <h2 class="post-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h2>
                                        <div class="post-meta">
                                            <span class="post-date">
                                                <i class="far fa-calendar"></i>
                                                <?php echo get_the_date(); ?>
                                            </span>
                                            <span class="post-author">
                                                <i class="far fa-user"></i>
                                                <?php the_author(); ?>
                                            </span>
                                        </div>
                                    </header>
                                    
                                    <div class="post-excerpt">
                                        <?php the_excerpt(); ?>
                                    </div>
                                    
                                    <footer class="post-footer">
                                        <a href="<?php the_permalink(); ?>" class="read-more">
                                            <?php _e('Read More', 'visionx'); ?>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </footer>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>
                    
                    <?php the_posts_pagination(); ?>
                    
                <?php else: ?>
                    <div class="no-content">
                        <h3><?php _e('No posts found', 'visionx'); ?></h3>
                        <p><?php _e('Sorry, no posts matched your criteria.', 'visionx'); ?></p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if (is_active_sidebar('sidebar-1')): ?>
                <aside class="sidebar">
                    <?php dynamic_sidebar('sidebar-1'); ?>
                </aside>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>