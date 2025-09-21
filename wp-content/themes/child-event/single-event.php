<?php
/**
 * The template for displaying single event posts
 *
 * @package ChildEvent
 * @since 1.0.0
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-event'); ?>>
                
                <header class="entry-header">
                    
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="event-featured-image">
                            <?php the_post_thumbnail('event-large'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    
                    <div class="event-meta-single">
                        <?php
                        $event_date = get_post_meta(get_the_ID(), '_event_date', true);
                        $event_time = get_post_meta(get_the_ID(), '_event_time', true);
                        $event_location = get_post_meta(get_the_ID(), '_event_location', true);
                        $event_price = get_post_meta(get_the_ID(), '_event_price', true);
                        ?>
                        
                        <div class="event-details-grid">
                            
                            <?php if ($event_date) : ?>
                                <div class="event-detail-item">
                                    <i class="dashicons dashicons-calendar-alt"></i>
                                    <div class="detail-content">
                                        <strong><?php _e('Date:', 'child-event'); ?></strong>
                                        <span><?php echo date('F j, Y', strtotime($event_date)); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($event_time) : ?>
                                <div class="event-detail-item">
                                    <i class="dashicons dashicons-clock"></i>
                                    <div class="detail-content">
                                        <strong><?php _e('Time:', 'child-event'); ?></strong>
                                        <span><?php echo esc_html($event_time); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($event_location) : ?>
                                <div class="event-detail-item">
                                    <i class="dashicons dashicons-location-alt"></i>
                                    <div class="detail-content">
                                        <strong><?php _e('Location:', 'child-event'); ?></strong>
                                        <span><?php echo esc_html($event_location); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($event_price) : ?>
                                <div class="event-detail-item">
                                    <i class="dashicons dashicons-tag"></i>
                                    <div class="detail-content">
                                        <strong><?php _e('Price:', 'child-event'); ?></strong>
                                        <span><?php echo esc_html($event_price); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                        </div>
                        
                    </div>
                    
                </header>
                
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
                
                <div class="event-actions">
                    <a href="#" class="event-button event-register-btn" onclick="alert('Registration functionality would be implemented here');">
                        <?php _e('Register for Event', 'child-event'); ?>
                    </a>
                    
                    <div class="event-share">
                        <strong><?php _e('Share this event:', 'child-event'); ?></strong>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank" class="share-facebook">
                            <?php _e('Facebook', 'child-event'); ?>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank" class="share-twitter">
                            <?php _e('Twitter', 'child-event'); ?>
                        </a>
                        <a href="mailto:?subject=<?php echo urlencode(get_the_title()); ?>&body=<?php echo urlencode(get_permalink()); ?>" class="share-email">
                            <?php _e('Email', 'child-event'); ?>
                        </a>
                    </div>
                </div>
                
                <footer class="entry-footer">
                    <?php
                    $tags = get_the_tags();
                    if ($tags) :
                    ?>
                        <div class="event-tags">
                            <strong><?php _e('Tags:', 'child-event'); ?></strong>
                            <?php foreach ($tags as $tag) : ?>
                                <a href="<?php echo get_tag_link($tag->term_id); ?>" class="event-tag">
                                    <?php echo esc_html($tag->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </footer>
                
            </article>
            
            <!-- Event Navigation -->
            <nav class="event-navigation">
                <div class="nav-previous">
                    <?php
                    $prev_post = get_previous_post(false, '', 'event');
                    if ($prev_post) :
                    ?>
                        <a href="<?php echo get_permalink($prev_post->ID); ?>">
                            <span class="nav-subtitle"><?php _e('Previous Event', 'child-event'); ?></span>
                            <span class="nav-title"><?php echo esc_html($prev_post->post_title); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
                
                <div class="nav-next">
                    <?php
                    $next_post = get_next_post(false, '', 'event');
                    if ($next_post) :
                    ?>
                        <a href="<?php echo get_permalink($next_post->ID); ?>">
                            <span class="nav-subtitle"><?php _e('Next Event', 'child-event'); ?></span>
                            <span class="nav-title"><?php echo esc_html($next_post->post_title); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </nav>
            
            <!-- Related Events -->
            <?php
            $related_events = new WP_Query(array(
                'post_type' => 'event',
                'posts_per_page' => 3,
                'post__not_in' => array(get_the_ID()),
                'orderby' => 'rand',
            ));
            
            if ($related_events->have_posts()) :
            ?>
                <section class="related-events">
                    <h3><?php _e('Related Events', 'child-event'); ?></h3>
                    <div class="related-events-grid">
                        <?php while ($related_events->have_posts()) : $related_events->the_post(); ?>
                            <div class="related-event-item">
                                <?php if (has_post_thumbnail()) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('event-thumbnail'); ?>
                                    </a>
                                <?php endif; ?>
                                <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </section>
                <?php wp_reset_postdata(); ?>
            <?php endif; ?>
            
        <?php endwhile; ?>
        
    </main>
</div>

<?php get_sidebar(); ?>
<?php get_footer(); ?>