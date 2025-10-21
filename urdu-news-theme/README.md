# Urdu News Pro - اردو نیوز پرو

A state-of-the-art WordPress theme for Urdu news websites, inspired by leading news platforms like Al Jazeera, DW Urdu, and BBC Urdu.

## مخصوصیات (Features)

### Core Features

- **RTL Support**: Full right-to-left (RTL) language support for Urdu
- **Responsive Design**: Mobile-first approach with perfect display on all devices
- **Dark Mode**: Toggle between light and dark themes
- **Modern Typography**: Beautiful Urdu fonts including Jameel Noori Nastaleeq and Noto Nastaliq Urdu
- **Clean & Minimalist**: Professional design with ample whitespace
- **SEO Optimized**: Built with best SEO practices

### News Features

1. **Breaking News Ticker**: Dynamic scrolling ticker for breaking news
2. **Live News Feeds**: Real-time news updates with auto-refresh
3. **Hero Section**: Large banner for main stories
4. **Regional News**: Dedicated section for regional news coverage
5. **International News**: Global news section
6. **Investigative Journalism**: Special section for in-depth reports
7. **Citizen Journalism**:
   - Text shorts for user-submitted news
   - Video shorts section
8. **Opinion Section**:
   - Op-Ed columns
   - Editorial section
9. **Category Sections**:
   - Sports (کھیل)
   - Art (فن)
   - Tech (ٹیک)
   - Finance (فنانس)

### Interactive Elements

- **Live Date & Time**: Displays both Gregorian and Islamic (Hijri) dates in Urdu
- **Social Media Integration**: Share buttons and social media links
- **Search Functionality**: Advanced search with Urdu support
- **Comments System**: Built-in commenting with Urdu support
- **Popular Posts Widget**: Most-read articles
- **Editor's Pick**: Curated content section
- **Video Gallery**: Embedded video support

### Technical Features

- **Custom Post Types**:
  - Live Feeds
  - Citizen News
  - Video Shorts
  - Investigative Reports
- **Custom Taxonomies**:
  - News Categories
  - Regions
- **AJAX Support**: Dynamic content loading
- **WordPress Customizer Integration**: Easy theme customization
- **Widget Areas**: 4 footer areas + 1 sidebar
- **Custom Navigation Menus**: Primary and footer menus

## Installation تنصیب

### Method 1: Direct Upload

1. Download the theme zip file
2. Go to WordPress Admin Dashboard
3. Navigate to **Appearance → Themes → Add New**
4. Click **Upload Theme**
5. Choose the zip file and click **Install Now**
6. After installation, click **Activate**

### Method 2: FTP Upload

1. Extract the theme zip file
2. Upload the `urdu-news-theme` folder to `/wp-content/themes/` directory via FTP
3. Go to WordPress Admin Dashboard
4. Navigate to **Appearance → Themes**
5. Find "Urdu News Pro" and click **Activate**

## Initial Setup ابتدائی سیٹ اپ

### 1. Upload Logo

1. Go to **Appearance → Customize**
2. Click on **Site Identity**
3. Upload your logo
4. Add site tagline in Urdu (default: آپ کی ہر خبر، ہر پل کی اطلاع)

### 2. Setup Menus

1. Go to **Appearance → Menus**
2. Create a new menu
3. Add pages/categories to the menu
4. Assign to "Primary Menu" location

**Recommended Menu Structure:**
- ہوم (Home)
- لائیو نیوز (Live News)
- علاقائی خبریں (Regional News)
- بین الاقوامی خبریں (International News)
- تحقیقاتی صحافت (Investigative Journalism)
- شہری صحافت (Citizen Journalism)
  - تحریری خبریں (Text Shorts)
  - ویڈیو شارٹس (Video Shorts)
- آراء (Opinion)
  - کالم (Op-Ed)
  - اداریہ (Editorial)
- کھیل (Sports)
- فن (Art)
- ٹیک (Tech)
- فنانس (Finance)

### 3. Configure Theme Options

Go to **Appearance → Customize → Theme Options**:

- Enable/disable dark mode toggle
- Set social media URLs (Facebook, Twitter, Instagram, YouTube, WhatsApp)
- Customize colors
- Adjust typography settings
- Configure layout options

### 4. Create Required Categories

Create these categories for optimal functionality:

- بین الاقوامی (international)
- علاقائی (regional)
- کھیل (sports)
- فن (art)
- ٹیک (tech)
- فنانس (finance)
- آراء (opinion)
- کالم (op-ed)
- اداریہ (editorial)

### 5. Setup Widgets

Go to **Appearance → Widgets** and add widgets to:
- Main Sidebar
- Footer Area 1, 2, 3, 4

## Using Custom Post Types

### Live Feeds (لائیو فیڈز)

1. Go to **Live Feeds → Add New**
2. Enter the news update
3. Add featured image (optional)
4. Publish

### Citizen News (شہری خبریں)

1. Go to **Citizen News → Add New**
2. Enter user-submitted news
3. Add author information
4. Publish

### Video Shorts (ویڈیو شارٹس)

1. Go to **Video Shorts → Add New**
2. Add video title
3. Upload video or embed URL in content
4. Add thumbnail as featured image
5. Publish

### Investigative Reports (تحقیقاتی رپورٹس)

1. Go to **Investigative Reports → Add New**
2. Write in-depth article
3. Add featured image
4. Publish

## Marking Posts as Breaking News

1. Edit any post
2. Look for "Breaking News" meta box in sidebar
3. Check "Mark as Breaking News"
4. Update/Publish
5. The post will appear in the breaking news ticker

## Customization تخصیص

### Color Scheme

Go to **Appearance → Customize → Color Scheme**:
- Primary Color (default: #1a4d8f)
- Secondary Color (default: #c9a961)
- Accent Color (default: #2ecc71)

### Typography

Go to **Appearance → Customize → Typography**:
- Heading Font (Jameel Noori Nastaleeq / Noto Nastaliq Urdu)
- Body Font (Noto Nastaliq Urdu / Jameel Noori Nastaleeq)
- Base Font Size (12-24px)

### Layout Options

Go to **Appearance → Customize → Layout Options**:
- Sidebar Position (Left/Right)
- Container Width (1000-2000px)

### Header Options

Go to **Appearance → Customize → Header Options**:
- Show/Hide Date & Time
- Show/Hide Islamic (Hijri) Date
- Show/Hide Breaking News Ticker

## Adding Custom CSS

If you need to add custom styles:

1. Go to **Appearance → Customize → Additional CSS**
2. Add your custom CSS code
3. Click **Publish**

## Social Media Setup

1. Go to **Appearance → Customize → Theme Options**
2. Add URLs for:
   - Facebook URL
   - Twitter URL
   - Instagram URL
   - YouTube URL
   - WhatsApp URL

## Performance Optimization

### Recommended Plugins

1. **Caching**: WP Super Cache or W3 Total Cache
2. **Image Optimization**: Smush or ShortPixel
3. **SEO**: Yoast SEO or Rank Math
4. **Security**: Wordfence or Sucuri
5. **Backup**: UpdraftPlus

### Best Practices

1. Use image optimization plugins
2. Enable browser caching
3. Use a CDN for static assets
4. Minify CSS and JavaScript
5. Keep WordPress and plugins updated

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Requirements متقضیات

- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher

## Support

For support and questions:
- Check documentation
- Visit WordPress support forums
- Contact theme developer

## Changelog تبدیلیاں

### Version 1.0.0
- Initial release
- Complete Urdu news website functionality
- RTL support
- Dark mode
- Custom post types
- Live news feeds
- Breaking news ticker
- Responsive design
- SEO optimized

## Credits

- Fonts: Google Fonts (Noto Nastaliq Urdu, Jameel Noori Nastaleeq)
- Icons: Font Awesome 6.4.0
- Inspiration: Al Jazeera, DW Urdu, BBC Urdu

## License

This theme is licensed under the GNU General Public License v2 or later.

## Author

Developed with ❤️ for the Urdu-speaking community

---

## Quick Start Guide فوری شروعات گائیڈ

1. **Install & Activate** the theme
2. **Upload logo** via Customizer
3. **Create menus** with recommended structure
4. **Add social media URLs** in Theme Options
5. **Create categories** as listed above
6. **Start publishing** posts in different categories
7. **Mark important posts** as Breaking News
8. **Customize colors** and typography as needed

For detailed documentation, refer to the sections above.

**خوش آمدید! - Welcome to Urdu News Pro!**
