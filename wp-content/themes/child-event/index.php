<?php
/**
 * The main template file for Child Event Theme
 *
 * @package ChildEvent
 * @since 1.0.0
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        
        <?php if (have_posts()) : ?>
            
            <header class="page-header">
                <h1 class="page-title">
                    <?php
                    if (is_home() && !is_front_page()) {
                        single_post_title();
                    } else {
                        _e('Latest Posts', 'child-event');
                    }
                    ?>
                </h1>
            </header>
            
            <div class="posts-container">
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="post-content">
                            
                            <header class="entry-header">
                                <h2 class="entry-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                
                                <div class="entry-meta">
                                    <span class="posted-on">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php echo get_the_date(); ?>
                                        </a>
                                    </span>
                                    <span class="byline">
                                        <?php _e('by', 'child-event'); ?>
                                        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                            <?php the_author(); ?>
                                        </a>
                                    </span>
                                    <?php if (get_comments_number() > 0) : ?>
                                        <span class="comments-link">
                                            <a href="<?php comments_link(); ?>">
                                                <?php comments_number('0 Comments', '1 Comment', '% Comments'); ?>
                                            </a>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </header>
                            
                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    <?php _e('Read More', 'child-event'); ?>
                                </a>
                            </footer>
                            
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
            </div>
            
            <?php
            // Pagination
            the_posts_pagination(array(
                'mid_size' => 2,
                'prev_text' => __('Previous', 'child-event'),
                'next_text' => __('Next', 'child-event'),
            ));
            ?>
            
        <?php else : ?>
            
            <div class="no-content">
                <h2><?php _e('Nothing Found', 'child-event'); ?></h2>
                <p><?php _e('It looks like nothing was found at this location. Maybe try a search?', 'child-event'); ?></p>
                <?php get_search_form(); ?>
            </div>
            
        <?php endif; ?>
        
    </main>
</div>

<?php get_sidebar(); ?>
<?php get_footer(); ?>