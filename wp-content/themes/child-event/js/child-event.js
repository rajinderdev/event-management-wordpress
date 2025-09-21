/**
 * Child Event Theme JavaScript
 * 
 * @package ChildEvent
 * @since 1.0.0
 */

(function($) {
    'use strict';

    // Document ready function
    $(document).ready(function() {
        
        // Initialize theme functionality
        initEventCards();
        initDateFormatting();
        initScrollAnimations();
        
    });

    /**
     * Initialize event card interactions
     */
    function initEventCards() {
        $('.event-card').hover(
            function() {
                $(this).addClass('hovered');
            },
            function() {
                $(this).removeClass('hovered');
            }
        );

        // Add click event for event cards
        $('.event-card').on('click', function(e) {
            if (!$(e.target).is('a, button')) {
                var link = $(this).find('a').first().attr('href');
                if (link) {
                    window.location.href = link;
                }
            }
        });
    }

    /**
     * Format event dates nicely
     */
    function initDateFormatting() {
        $('.event-date').each(function() {
            var dateText = $(this).text();
            if (dateText) {
                var date = new Date(dateText);
                if (!isNaN(date.getTime())) {
                    var options = { 
                        weekday: 'short', 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric' 
                    };
                    var formattedDate = date.toLocaleDateString('en-US', options);
                    $(this).text(formattedDate);
                }
            }
        });
    }

    /**
     * Initialize scroll animations
     */
    function initScrollAnimations() {
        // Check if element is in viewport
        function isElementInViewport(el) {
            var rect = el.getBoundingClientRect();
            return (
                rect.top >= 0 &&
                rect.left >= 0 &&
                rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.right <= (window.innerWidth || document.documentElement.clientWidth)
            );
        }

        // Add animation class when element comes into view
        function checkAnimation() {
            $('.event-card').each(function() {
                if (isElementInViewport(this)) {
                    $(this).addClass('animate-in');
                }
            });
        }

        // Check on scroll and load
        $(window).on('scroll', checkAnimation);
        $(window).on('load', checkAnimation);
        
        // Initial check
        checkAnimation();
    }

    /**
     * Mobile menu toggle (if needed)
     */
    function initMobileMenu() {
        $('.mobile-menu-toggle').on('click', function() {
            $('.main-navigation').toggleClass('active');
            $(this).toggleClass('active');
        });
    }

    /**
     * Smooth scrolling for anchor links
     */
    function initSmoothScrolling() {
        $('a[href^="#"]').on('click', function(e) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 1000);
            }
        });
    }

    /**
     * Initialize search functionality
     */
    function initSearch() {
        $('#event-search').on('input', function() {
            var searchTerm = $(this).val().toLowerCase();
            
            $('.event-card').each(function() {
                var eventTitle = $(this).find('.event-title').text().toLowerCase();
                var eventDescription = $(this).find('.event-description').text().toLowerCase();
                
                if (eventTitle.includes(searchTerm) || eventDescription.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
    }

    /**
     * Initialize event filtering
     */
    function initEventFiltering() {
        $('.event-filter').on('change', function() {
            var filterValue = $(this).val();
            
            if (filterValue === 'all') {
                $('.event-card').show();
            } else {
                $('.event-card').hide();
                $('.event-card[data-category="' + filterValue + '"]').show();
            }
        });
    }

    // Initialize additional features when DOM is ready
    $(document).ready(function() {
        initMobileMenu();
        initSmoothScrolling();
        initSearch();
        initEventFiltering();
    });

})(jQuery);