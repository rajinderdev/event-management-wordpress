# SEO Manager Plugin

A comprehensive SEO management plugin for WordPress that handles meta tags, sitemaps, social media optimization, analytics, and more.

## Features

### 🎯 **Core SEO Features**
- **Meta Tags Management**: Custom titles, descriptions, keywords for all pages
- **SEO Score Analysis**: Real-time content analysis with actionable recommendations
- **Focus Keyword Optimization**: Keyword density analysis and optimization suggestions
- **Canonical URLs**: Prevent duplicate content issues
- **Robots Meta Tags**: Control search engine indexing

### 🗺️ **XML Sitemaps**
- **Automatic Generation**: Dynamic XML sitemaps for posts, pages, categories, and custom post types
- **Search Engine Submission**: Automatic sitemap submission to search engines
- **Custom Post Type Support**: Including events and other custom content types
- **Image Sitemaps**: Include images in sitemaps for better search visibility

### 📱 **Social Media Optimization**
- **Open Graph Tags**: Facebook, LinkedIn optimization
- **Twitter Cards**: Enhanced Twitter sharing
- **Social Images**: Automatic social media image optimization
- **Social Profiles**: Link your social media accounts

### 📊 **Analytics & Tracking**
- **Google Analytics Integration**: Easy setup and tracking
- **Search Console Integration**: Monitor search performance
- **Internal Analytics**: Track page views and SEO performance
- **Performance Reports**: Detailed SEO performance analysis

### 🔍 **Schema Markup**
- **Structured Data**: Automatic schema markup for better search results
- **Rich Snippets**: Support for articles, events, organizations, and more
- **Breadcrumb Schema**: Enhanced navigation for search engines
- **Custom Post Type Schema**: Specialized markup for events and other content types

### ⚙️ **Admin Features**
- **SEO Dashboard**: Overview of your site's SEO performance
- **Bulk Optimization**: Identify and fix SEO issues across your site
- **SEO Columns**: View SEO scores directly in post/page lists
- **Real-time Analysis**: Live SEO feedback while editing content

## Installation

1. Upload the `seo-manager` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to **SEO Manager** in your admin menu to configure settings

## Quick Setup

### 1. Basic Configuration
- Navigate to **SEO Manager → Settings**
- Configure your site's basic SEO settings
- Set up Google Analytics and Search Console (optional)

### 2. Content Optimization
- Edit any post or page
- Scroll down to the **SEO Settings** meta box
- Add your focus keyword, SEO title, and meta description
- Watch the SEO score update in real-time

### 3. Social Media Setup
- Configure social media settings in **SEO Manager → Settings**
- Add your social media profiles
- Set default sharing images

## Configuration Options

### General Settings
- **Title Separator**: Choose how page titles are separated
- **Enable/Disable Features**: Toggle sitemaps, social tags, analytics, etc.
- **Content Length Preferences**: Set optimal lengths for titles and descriptions

### Analytics Settings
- **Google Analytics ID**: Add your GA tracking code
- **Search Console**: Verify your site with Google
- **Bing Webmaster**: Add Bing verification

### Social Media Settings
- **Facebook App ID**: For enhanced Facebook integration
- **Twitter Username**: Your site's Twitter handle
- **Default Images**: Fallback images for social sharing

## Using the Plugin

### SEO Meta Box
When editing posts or pages, you'll see the **SEO Settings** meta box with:
- **Focus Keyword**: Main keyword you want to rank for
- **SEO Title**: Custom title for search engines (50-60 characters recommended)
- **Meta Description**: Brief description for search results (120-160 characters)
- **Keywords**: Additional keywords (comma-separated)
- **Canonical URL**: Prevent duplicate content
- **Robots Meta**: Control search engine behavior

### SEO Analysis
The plugin provides real-time analysis showing:
- **SEO Score**: 0-100 rating of your content's optimization
- **Recommendations**: Specific suggestions to improve your score
- **Keyword Density**: Analysis of focus keyword usage
- **Content Metrics**: Word count, readability, and more

### Dashboard Overview
The SEO Manager dashboard shows:
- **Total Content**: Posts and pages on your site
- **SEO Optimized**: Content with complete SEO data
- **Average Score**: Site-wide SEO performance
- **Recent Issues**: Content needing attention

## Tools

### Sitemap Generator
- **Manual Generation**: Force regenerate sitemaps
- **Automatic Updates**: Sitemaps update when content changes
- **Multiple Formats**: Support for various content types

### SEO Analysis Tool
- **Site-wide Scan**: Analyze all your content at once
- **Issue Detection**: Find common SEO problems
- **Bulk Actions**: Fix multiple issues quickly

### Robots.txt Editor
- **Built-in Editor**: Modify your robots.txt file
- **Validation**: Ensure proper syntax
- **Backup**: Automatic backup before changes

## Analytics Dashboard

### Performance Metrics
- **SEO Scores**: Track improvement over time
- **Top Pages**: See your best-performing content
- **Issue Tracking**: Monitor and resolve SEO problems

### Reporting
- **Automated Reports**: Regular SEO performance summaries
- **Export Options**: CSV and JSON export for external analysis
- **Historical Data**: Track changes and improvements

## Best Practices

### Content Optimization
1. **Focus Keywords**: Choose one primary keyword per page
2. **Title Optimization**: Include keywords naturally in titles
3. **Meta Descriptions**: Write compelling descriptions that encourage clicks
4. **Content Quality**: Aim for 300+ words with valuable information
5. **Images**: Always include featured images and alt text

### Technical SEO
1. **Site Speed**: Optimize images and use caching
2. **Mobile-Friendly**: Ensure responsive design
3. **Internal Linking**: Link between related content
4. **Clean URLs**: Use descriptive, keyword-rich permalinks

### Social Media
1. **Consistent Branding**: Use consistent images and descriptions
2. **Engaging Content**: Write social-friendly descriptions
3. **Image Optimization**: Use high-quality images for social sharing

## Troubleshooting

### Common Issues

**Sitemap Not Working**
- Check permalink settings
- Ensure mod_rewrite is enabled
- Verify .htaccess permissions

**Analytics Not Tracking**
- Verify Google Analytics ID format
- Check for ad blockers
- Ensure tracking code placement

**SEO Scores Not Updating**
- Clear any caching plugins
- Check JavaScript console for errors
- Ensure jQuery is loaded

### Getting Help
1. Check the plugin documentation
2. Review WordPress and server error logs
3. Test with default theme and no other plugins
4. Contact support with specific error messages

## Compatibility

### WordPress Versions
- **Minimum**: WordPress 5.0
- **Tested up to**: WordPress 6.3
- **PHP Requirements**: PHP 7.4 or higher

### Theme Compatibility
- Works with any properly coded WordPress theme
- Special support for popular themes
- Custom CSS options for styling

### Plugin Compatibility
- **Caching Plugins**: Compatible with major caching solutions
- **Page Builders**: Works with Gutenberg, Elementor, etc.
- **WooCommerce**: Enhanced e-commerce SEO features

## Advanced Usage

### Custom Post Types
The plugin automatically supports custom post types and provides:
- Custom schema markup
- Specialized meta boxes
- Sitemap inclusion

### Developer Hooks
- **Actions**: Customize plugin behavior
- **Filters**: Modify output and functionality
- **Template Tags**: Use in custom themes

### API Integration
- REST API endpoints for SEO data
- Webhook support for external tools
- Export/import functionality

## Performance

### Optimization Features
- **Lazy Loading**: Efficient script loading
- **Caching**: Smart caching of generated data
- **Database Optimization**: Minimal database impact
- **CDN Ready**: Works with content delivery networks

### Monitoring
- **Performance Metrics**: Track page load impact
- **Error Logging**: Monitor for issues
- **Usage Statistics**: Understand plugin impact

## Security

### Data Protection
- **Sanitization**: All input is properly sanitized
- **Validation**: Data validation at all entry points
- **Nonce Protection**: CSRF protection for forms
- **Capability Checks**: Proper permission verification

### Privacy Compliance
- **GDPR Ready**: Respects user privacy preferences
- **Data Minimization**: Collects only necessary data
- **Anonymization**: Options for anonymous analytics

## Updates and Maintenance

### Automatic Updates
- Compatible with WordPress auto-updates
- Backup recommendations before major updates
- Change log available for all updates

### Manual Maintenance
- **Database Cleanup**: Remove unnecessary data
- **Cache Clearing**: Clear plugin caches when needed
- **Backup**: Regular backup of SEO settings

## Support

For support, documentation, and updates:
- Plugin documentation
- WordPress.org support forums
- Developer resources

---

**Version**: 1.0.0  
**Author**: Your Name  
**License**: GPL v2 or later