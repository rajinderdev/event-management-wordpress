/**
 * SEO Manager Frontend JavaScript
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        
        // Track page engagement for analytics
        trackPageEngagement();
        
        // Initialize scroll tracking
        initScrollTracking();
        
        // Initialize click tracking
        initClickTracking();
        
    });
    
    /**
     * Track page engagement metrics
     */
    function trackPageEngagement() {
        var startTime = Date.now();
        var maxScroll = 0;
        var isActive = true;
        
        // Track time on page
        $(window).on('beforeunload', function() {
            var timeOnPage = Date.now() - startTime;
            
            // Send analytics data if available
            if (typeof gtag !== 'undefined') {
                gtag('event', 'page_engagement', {
                    'time_on_page': Math.round(timeOnPage / 1000),
                    'max_scroll_percentage': maxScroll
                });
            }
        });
        
        // Track user activity
        $(document).on('mousemove keypress scroll touchstart', function() {
            isActive = true;
        });
        
        // Check if user is idle
        setInterval(function() {
            if (isActive) {
                isActive = false;
            }
        }, 30000); // Check every 30 seconds
    }
    
    /**
     * Initialize scroll tracking
     */
    function initScrollTracking() {
        var scrollDepths = [25, 50, 75, 100];
        var trackedDepths = [];
        
        $(window).on('scroll', function() {
            var scrollTop = $(window).scrollTop();
            var docHeight = $(document).height() - $(window).height();
            var scrollPercent = Math.round((scrollTop / docHeight) * 100);
            
            // Track scroll milestones
            scrollDepths.forEach(function(depth) {
                if (scrollPercent >= depth && trackedDepths.indexOf(depth) === -1) {
                    trackedDepths.push(depth);
                    
                    // Send scroll tracking event
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'scroll', {
                            'scroll_depth': depth
                        });
                    }
                }
            });
        });
    }
    
    /**
     * Initialize click tracking for important elements
     */
    function initClickTracking() {
        // Track clicks on important elements
        $('a[href^="mailto:"], a[href^="tel:"]').on('click', function() {
            var href = $(this).attr('href');
            var type = href.indexOf('mailto:') === 0 ? 'email' : 'phone';
            
            if (typeof gtag !== 'undefined') {
                gtag('event', 'contact_click', {
                    'contact_type': type,
                    'contact_value': href
                });
            }
        });
        
        // Track external link clicks
        $('a[href^="http"]').not('a[href*="' + window.location.hostname + '"]').on('click', function() {
            var url = $(this).attr('href');
            
            if (typeof gtag !== 'undefined') {
                gtag('event', 'click', {
                    'event_category': 'outbound',
                    'event_label': url,
                    'transport_type': 'beacon'
                });
            }
        });
        
        // Track social media clicks
        $('a[href*="facebook.com"], a[href*="twitter.com"], a[href*="linkedin.com"], a[href*="instagram.com"]').on('click', function() {
            var url = $(this).attr('href');
            var platform = 'unknown';
            
            if (url.indexOf('facebook.com') !== -1) platform = 'facebook';
            else if (url.indexOf('twitter.com') !== -1) platform = 'twitter';
            else if (url.indexOf('linkedin.com') !== -1) platform = 'linkedin';
            else if (url.indexOf('instagram.com') !== -1) platform = 'instagram';
            
            if (typeof gtag !== 'undefined') {
                gtag('event', 'social_click', {
                    'social_platform': platform,
                    'social_url': url
                });
            }
        });
    }
    
    /**
     * Enhanced search functionality
     */
    function initSearchEnhancements() {
        var searchForm = $('form[role="search"], .search-form, #searchform');
        
        searchForm.on('submit', function() {
            var searchTerm = $(this).find('input[type="search"], input[name="s"]').val();
            
            if (typeof gtag !== 'undefined' && searchTerm) {
                gtag('event', 'search', {
                    'search_term': searchTerm
                });
            }
        });
    }
    
    /**
     * Form submission tracking
     */
    function initFormTracking() {
        $('form').not('form[role="search"]').on('submit', function() {
            var formId = $(this).attr('id') || 'unknown';
            var formClass = $(this).attr('class') || 'unknown';
            
            if (typeof gtag !== 'undefined') {
                gtag('event', 'form_submit', {
                    'form_id': formId,
                    'form_class': formClass
                });
            }
        });
    }
    
    /**
     * Video engagement tracking
     */
    function initVideoTracking() {
        $('video').each(function() {
            var video = this;
            var tracked = {
                start: false,
                quarter: false,
                half: false,
                threeQuarter: false,
                complete: false
            };
            
            $(video).on('play', function() {
                if (!tracked.start) {
                    tracked.start = true;
                    
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'video_start', {
                            'video_title': $(video).attr('title') || 'unknown'
                        });
                    }
                }
            });
            
            $(video).on('timeupdate', function() {
                var percent = (video.currentTime / video.duration) * 100;
                
                if (percent >= 25 && !tracked.quarter) {
                    tracked.quarter = true;
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'video_progress', {
                            'video_title': $(video).attr('title') || 'unknown',
                            'video_percent': 25
                        });
                    }
                }
                
                if (percent >= 50 && !tracked.half) {
                    tracked.half = true;
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'video_progress', {
                            'video_title': $(video).attr('title') || 'unknown',
                            'video_percent': 50
                        });
                    }
                }
                
                if (percent >= 75 && !tracked.threeQuarter) {
                    tracked.threeQuarter = true;
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'video_progress', {
                            'video_title': $(video).attr('title') || 'unknown',
                            'video_percent': 75
                        });
                    }
                }
            });
            
            $(video).on('ended', function() {
                if (!tracked.complete) {
                    tracked.complete = true;
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'video_complete', {
                            'video_title': $(video).attr('title') || 'unknown'
                        });
                    }
                }
            });
        });
    }
    
    /**
     * Initialize all tracking functions
     */
    function initAllTracking() {
        initSearchEnhancements();
        initFormTracking();
        initVideoTracking();
    }
    
    // Initialize everything
    initAllTracking();
    
    /**
     * Page load performance tracking
     */
    $(window).on('load', function() {
        // Track page load time
        setTimeout(function() {
            if (typeof performance !== 'undefined' && performance.timing) {
                var loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
                
                if (typeof gtag !== 'undefined' && loadTime > 0) {
                    gtag('event', 'page_load_time', {
                        'page_load_time': loadTime,
                        'custom_parameter': 'page_performance'
                    });
                }
            }
        }, 0);
    });
    
})(jQuery);