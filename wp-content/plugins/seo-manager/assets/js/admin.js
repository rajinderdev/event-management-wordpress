/**
 * SEO Manager Admin JavaScript
 */

jQuery(document).ready(function($) {
    'use strict';
    
    // Character counters
    function initCharacterCounters() {
        $('#seo_title').on('input', function() {
            updateCharacterCount($(this), '#title-count', 60);
        });
        
        $('#seo_description').on('input', function() {
            updateCharacterCount($(this), '#description-count', 160);
        });
        
        // Initialize on page load
        updateCharacterCount($('#seo_title'), '#title-count', 60);
        updateCharacterCount($('#seo_description'), '#description-count', 160);
    }
    
    function updateCharacterCount(input, counter, limit) {
        var length = input.val().length;
        var counterEl = $(counter);
        
        counterEl.text(length);
        
        // Remove existing classes
        counterEl.parent().removeClass('over-limit good-length');
        
        if (length > limit) {
            counterEl.parent().addClass('over-limit');
        } else if (length >= limit * 0.8) {
            counterEl.parent().addClass('good-length');
        }
    }
    
    // SEO Analysis
    function initSEOAnalysis() {
        $('#seo_title, #seo_description, #seo_focus_keyword').on('input', function() {
            calculateSEOScore();
        });
        
        // Initial calculation
        calculateSEOScore();
    }
    
    function calculateSEOScore() {
        var score = 0;
        var recommendations = [];
        
        var title = $('#seo_title').val();
        var description = $('#seo_description').val();
        var keyword = $('#seo_focus_keyword').val();
        var content = $('#content').val() || '';
        
        // Check title
        if (title.length > 0) {
            score += 20;
            if (title.length >= 30 && title.length <= 60) {
                score += 10;
            } else {
                recommendations.push({
                    text: 'Title should be between 30-60 characters',
                    type: 'medium'
                });
            }
        } else {
            recommendations.push({
                text: 'Add an SEO title',
                type: 'high'
            });
        }
        
        // Check description
        if (description.length > 0) {
            score += 20;
            if (description.length >= 120 && description.length <= 160) {
                score += 10;
            } else {
                recommendations.push({
                    text: 'Meta description should be between 120-160 characters',
                    type: 'medium'
                });
            }
        } else {
            recommendations.push({
                text: 'Add a meta description',
                type: 'high'
            });
        }
        
        // Check focus keyword
        if (keyword.length > 0) {
            score += 10;
            
            // Check if keyword is in title
            if (title.toLowerCase().indexOf(keyword.toLowerCase()) !== -1) {
                score += 10;
            } else {
                recommendations.push({
                    text: 'Include focus keyword in title',
                    type: 'medium'
                });
            }
            
            // Check if keyword is in content
            if (content.toLowerCase().indexOf(keyword.toLowerCase()) !== -1) {
                score += 10;
            } else {
                recommendations.push({
                    text: 'Include focus keyword in content',
                    type: 'medium'
                });
            }
        } else {
            recommendations.push({
                text: 'Set a focus keyword',
                type: 'high'
            });
        }
        
        // Check content length
        var wordCount = content.split(' ').filter(function(word) {
            return word.length > 0;
        }).length;
        
        if (wordCount >= 300) {
            score += 10;
        } else {
            recommendations.push({
                text: 'Content should be at least 300 words (currently ' + wordCount + ' words)',
                type: 'medium'
            });
        }
        
        // Check featured image
        if ($('#set-post-thumbnail img').length > 0) {
            score += 10;
        } else {
            recommendations.push({
                text: 'Add a featured image',
                type: 'low'
            });
        }
        
        // Update display
        updateSEOScoreDisplay(score, recommendations);
    }
    
    function updateSEOScoreDisplay(score, recommendations) {
        var scoreEl = $('#seo-score .score');
        var recommendationsEl = $('#seo-recommendations');
        
        // Update score
        scoreEl.text(score);
        scoreEl.removeClass('good average poor');
        
        if (score >= 80) {
            scoreEl.addClass('good');
        } else if (score >= 60) {
            scoreEl.addClass('average');
        } else {
            scoreEl.addClass('poor');
        }
        
        // Update recommendations
        recommendationsEl.empty();
        
        if (recommendations.length === 0) {
            recommendationsEl.html('<div class="seo-recommendation low">Great! Your content is well optimized.</div>');
        } else {
            recommendations.forEach(function(rec) {
                recommendationsEl.append(
                    '<div class="seo-recommendation ' + rec.type + '">' + rec.text + '</div>'
                );
            });
        }
    }
    
    // AJAX Functions
    function initAJAXHandlers() {
        // Generate sitemap
        $('#generate-sitemap').on('click', function() {
            var button = $(this);
            var result = $('#sitemap-result');
            
            button.prop('disabled', true).text(seoManager.strings.saving);
            
            $.ajax({
                url: seoManager.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'seo_manager_generate_sitemap',
                    nonce: seoManager.nonce
                },
                success: function(response) {
                    if (response.success) {
                        result.html('<div class="seo-notification success">Sitemap generated successfully!</div>');
                    } else {
                        result.html('<div class="seo-notification error">Error generating sitemap.</div>');
                    }
                },
                error: function() {
                    result.html('<div class="seo-notification error">AJAX error occurred.</div>');
                },
                complete: function() {
                    button.prop('disabled', false).text('Generate Sitemap');
                }
            });
        });
        
        // Analyze site
        $('#analyze-site').on('click', function() {
            var button = $(this);
            var result = $('#analysis-result');
            
            button.prop('disabled', true).text(seoManager.strings.saving);
            
            $.ajax({
                url: seoManager.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'seo_manager_analyze_site',
                    nonce: seoManager.nonce
                },
                success: function(response) {
                    if (response.success) {
                        result.html('<div class="seo-notification success">Analysis completed! Check the Analytics page for details.</div>');
                    } else {
                        result.html('<div class="seo-notification error">Error during analysis.</div>');
                    }
                },
                error: function() {
                    result.html('<div class="seo-notification error">AJAX error occurred.</div>');
                },
                complete: function() {
                    button.prop('disabled', false).text('Analyze Site');
                }
            });
        });
        
        // Save robots.txt
        $('#save-robots').on('click', function() {
            var button = $(this);
            var robotsContent = $('#robots-txt').val();
            
            button.prop('disabled', true).text(seoManager.strings.saving);
            
            $.ajax({
                url: seoManager.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'seo_manager_save_robots',
                    nonce: seoManager.nonce,
                    robots_content: robotsContent
                },
                success: function(response) {
                    if (response.success) {
                        showNotification('Robots.txt saved successfully!', 'success');
                    } else {
                        showNotification('Error saving robots.txt', 'error');
                    }
                },
                error: function() {
                    showNotification('AJAX error occurred', 'error');
                },
                complete: function() {
                    button.prop('disabled', false).text('Save Robots.txt');
                }
            });
        });
    }
    
    // Tab functionality
    function initTabs() {
        $('.seo-tab').on('click', function() {
            var tabId = $(this).data('tab');
            
            // Update tab buttons
            $('.seo-tab').removeClass('active');
            $(this).addClass('active');
            
            // Update tab content
            $('.seo-tab-content').removeClass('active');
            $('#' + tabId).addClass('active');
        });
    }
    
    // Notifications
    function showNotification(message, type) {
        var notification = $('<div class="seo-notification ' + type + '">' + message + '</div>');
        
        $('body').append(notification);
        
        setTimeout(function() {
            notification.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }
    
    // Settings form handling
    function initSettingsForm() {
        $('#seo-settings-form').on('submit', function(e) {
            e.preventDefault();
            
            var form = $(this);
            var submitButton = form.find('input[type="submit"]');
            
            submitButton.prop('disabled', true).val(seoManager.strings.saving);
            
            $.ajax({
                url: seoManager.ajaxUrl,
                type: 'POST',
                data: form.serialize() + '&action=seo_manager_save_settings&nonce=' + seoManager.nonce,
                success: function(response) {
                    if (response.success) {
                        showNotification(seoManager.strings.saved, 'success');
                    } else {
                        showNotification(seoManager.strings.error, 'error');
                    }
                },
                error: function() {
                    showNotification('AJAX error occurred', 'error');
                },
                complete: function() {
                    submitButton.prop('disabled', false).val('Save Changes');
                }
            });
        });
    }
    
    // Auto-save functionality
    function initAutoSave() {
        var autoSaveTimeout;
        
        $('#seo_title, #seo_description, #seo_keywords').on('input', function() {
            clearTimeout(autoSaveTimeout);
            
            autoSaveTimeout = setTimeout(function() {
                if ($('#post_ID').length > 0) {
                    var postId = $('#post_ID').val();
                    
                    $.ajax({
                        url: seoManager.ajaxUrl,
                        type: 'POST',
                        data: {
                            action: 'seo_manager_auto_save',
                            post_id: postId,
                            seo_title: $('#seo_title').val(),
                            seo_description: $('#seo_description').val(),
                            seo_keywords: $('#seo_keywords').val(),
                            nonce: seoManager.nonce
                        },
                        success: function(response) {
                            if (response.success) {
                                showNotification('SEO data auto-saved', 'success');
                            }
                        }
                    });
                }
            }, 2000); // Auto-save after 2 seconds of inactivity
        });
    }
    
    // Keyword density analysis
    function analyzeKeywordDensity() {
        var keyword = $('#seo_focus_keyword').val();
        var content = $('#content').val() || '';
        
        if (!keyword || !content) {
            return;
        }
        
        var words = content.toLowerCase().split(/\W+/).filter(function(word) {
            return word.length > 0;
        });
        
        var keywordCount = 0;
        var keywordWords = keyword.toLowerCase().split(' ');
        
        for (var i = 0; i <= words.length - keywordWords.length; i++) {
            var match = true;
            for (var j = 0; j < keywordWords.length; j++) {
                if (words[i + j] !== keywordWords[j]) {
                    match = false;
                    break;
                }
            }
            if (match) {
                keywordCount++;
            }
        }
        
        var density = (keywordCount / words.length) * 100;
        
        // Update keyword density display
        var densityEl = $('#keyword-density');
        if (densityEl.length === 0) {
            $('#seo-analysis').append('<div id="keyword-density"></div>');
            densityEl = $('#keyword-density');
        }
        
        var densityClass = '';
        var densityText = '';
        
        if (density < 0.5) {
            densityClass = 'low';
            densityText = 'Keyword density is too low (' + density.toFixed(2) + '%)';
        } else if (density > 3) {
            densityClass = 'high';
            densityText = 'Keyword density is too high (' + density.toFixed(2) + '%)';
        } else {
            densityClass = 'good';
            densityText = 'Keyword density is good (' + density.toFixed(2) + '%)';
        }
        
        densityEl.html('<div class="seo-recommendation ' + densityClass + '">' + densityText + '</div>');
    }
    
    // Initialize all functions
    function init() {
        initCharacterCounters();
        initSEOAnalysis();
        initAJAXHandlers();
        initTabs();
        initSettingsForm();
        initAutoSave();
        
        // Keyword density analysis
        $('#seo_focus_keyword, #content').on('input', function() {
            setTimeout(analyzeKeywordDensity, 500);
        });
    }
    
    // Run initialization
    init();
    
    // WordPress post editor integration
    if (typeof wp !== 'undefined' && wp.data) {
        // Gutenberg integration
        wp.data.subscribe(function() {
            var content = wp.data.select('core/editor').getEditedPostContent();
            $('#content').val(content);
            calculateSEOScore();
        });
    }
    
    // Classic editor integration
    if (typeof tinyMCE !== 'undefined') {
        tinyMCE.on('AddEditor', function(e) {
            e.editor.on('change keyup', function() {
                setTimeout(function() {
                    calculateSEOScore();
                }, 100);
            });
        });
    }
});