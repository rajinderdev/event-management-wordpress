<?php
/**
 * The template for displaying event archive pages
 *
 * @package ChildEvent
 * @since 1.0.0
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        
        <header class="page-header">
            <h1 class="page-title">
                <?php
                if (is_day()) {
                    printf(__('Daily Archives: %s', 'child-event'), get_the_date());
                } elseif (is_month()) {
                    printf(__('Monthly Archives: %s', 'child-event'), get_the_date('F Y'));
                } elseif (is_year()) {
                    printf(__('Yearly Archives: %s', 'child-event'), get_the_date('Y'));
                } else {
                    _e('Events', 'child-event');
                }
                ?>
            </h1>
            
            <?php if (get_the_archive_description()) : ?>
                <div class="archive-description">
                    <?php echo wp_kses_post(get_the_archive_description()); ?>
                </div>
            <?php endif; ?>
        </header>

        <!-- Event Search and Filter -->
        <div class="event-controls">
            <div class="event-search-container">
                <input type="text" id="event-search" placeholder="Search events..." />
            </div>
            <div class="event-filter-container">
                <select class="event-filter" id="event-category-filter">
                    <option value="all">All Categories</option>
                    <option value="conference">Conference</option>
                    <option value="workshop">Workshop</option>
                    <option value="seminar">Seminar</option>
                    <option value="networking">Networking</option>
                </select>
            </div>
        </div>

        <?php if (have_posts()) : ?>
            
            <div class="events-grid">
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('event-card'); ?>>
                        
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="event-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('event-thumbnail'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="event-content">
                            
                            <?php
                            $event_date = get_post_meta(get_the_ID(), '_event_date', true);
                            if ($event_date) :
                            ?>
                                <div class="event-date">
                                    <?php echo date('M j, Y', strtotime($event_date)); ?>
                                </div>
                            <?php endif; ?>
                            
                            <h2 class="event-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            
                            <div class="event-meta">
                                <?php
                                $event_time = get_post_meta(get_the_ID(), '_event_time', true);
                                $event_location = get_post_meta(get_the_ID(), '_event_location', true);
                                $event_price = get_post_meta(get_the_ID(), '_event_price', true);
                                ?>
                                
                                <?php if ($event_time) : ?>
                                    <span class="event-time">
                                        <i class="dashicons dashicons-clock"></i>
                                        <?php echo esc_html($event_time); ?>
                                    </span>
                                <?php endif; ?>
                                
                                <?php if ($event_location) : ?>
                                    <span class="event-location">
                                        <i class="dashicons dashicons-location-alt"></i>
                                        <?php echo esc_html($event_location); ?>
                                    </span>
                                <?php endif; ?>
                                
                                <?php if ($event_price) : ?>
                                    <span class="event-price">
                                        <i class="dashicons dashicons-tag"></i>
                                        <?php echo esc_html($event_price); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="event-description">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <a href="<?php the_permalink(); ?>" class="event-button">
                                <?php _e('Learn More', 'child-event'); ?>
                            </a>
                            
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
            
            <div class="no-events-found">
                <h2><?php _e('No events found', 'child-event'); ?></h2>
                <p><?php _e('Sorry, no events were found. Please check back later.', 'child-event'); ?></p>
            </div>
            
        <?php endif; ?>
        
    </main>
</div>

<?php get_sidebar(); ?>
<?php get_footer(); ?>