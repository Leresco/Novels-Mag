# Novels Mag Pro

A responsive WordPress theme for novels, news, blogs, publishers and online magazines.

## Initial foundation
- WordPress theme setup and translation domain
- Custom logo, header image and featured image support
- Topbar, primary, social and footer menu locations
- Responsive header and mobile navigation
- Breaking news strip foundation
- Main sidebar, below-banner widget areas and footer widgets
- Post card archive layout and pagination
- Basic light/dark mode toggle
- Scroll-to-top control
- Translatable strings and RTL-friendly structure

## Installation
1. Download or clone this repository.
2. Place the Novels-Mag theme folder in wp-content/themes/.
3. Activate Novels Mag Pro from Appearance > Themes.

## Development roadmap
Customizer controls, advanced ad management, homepage sections, archive and single-post options, demo import, seven loader styles, and the Adore Widgets collection will be implemented in later phases.

## License
GPL-2.0-or-later

## Demo content and first-time setup

Novels Mag Pro uses WordPress's native Starter Content system. On a fresh WordPress site, open **Appearance → Customize** and look for the starter-content preview. Choose **Publish** to add the sample Home, Latest Stories, About Us and Contact Us pages, a sample post, starter categories, and primary/footer menus.

Starter content is designed for a new or empty site. It is not a full demo importer and does not overwrite an established site's posts, pages or settings. Replace the sample copy, assign featured images, and configure widgets and advertisement slots under **Appearance → Widgets**.

For a clean homepage after publishing starter content, confirm **Settings → Reading** uses the Home page as the static front page and Latest Stories as the posts page.

## SEO, performance and security

- Uses the WordPress document title system and canonical URLs supplied by WordPress core.
- Adds a fallback meta description, Open Graph tags, Twitter card metadata and NewsArticle JSON-LD when a supported SEO plugin is not active.
- Avoids duplicate theme metadata and Article schema when Yoast SEO, Rank Math, SEOPress or All in One SEO is detected.
- Uses file modification timestamps for CSS and JavaScript cache-busting and defers the theme's footer script.
- Keeps WordPress native responsive image, srcset and lazy-loading behavior. The main single-post featured image is preloaded when available.
- Removes WordPress emoji front-end scripts and styles to reduce unnecessary requests.

### Recommended site-level security and SEO setup

Keep WordPress core, the theme and plugins updated; use strong unique administrator passwords and two-factor authentication; install only trusted plugins; enable HTTPS; maintain regular off-site backups; and use a reputable security/WAF service where appropriate. Configure an SEO plugin if you need XML sitemap controls, social previews, advanced schema or per-page metadata. WordPress core already provides XML sitemaps on supported versions.

The theme does not promise a particular Lighthouse score or search ranking. Results depend on hosting, plugins, images, fonts, caching, content quality and site configuration. Test the installed site with PageSpeed Insights, Search Console and your preferred structured-data validator.

## Translation and right-to-left support

The theme uses the `novels-mag` text domain and loads translations from `languages/`. A starter gettext catalogue is included at `languages/novels-mag.pot`; create locale-specific `.po` and compiled `.mo` files for languages such as Hausa (`ha_NG`) or Arabic (`ar`). The POT is a starter catalogue, not yet a complete extraction of every translatable source string.

WordPress controls the site's language and text direction. Set the language in **Settings → General → Site Language**. When WordPress reports an RTL locale, Novels Mag Pro automatically enqueues `assets/css/rtl.css`.

The Typography & Fonts Customizer now includes Cairo, Tajawal, Noto Sans Arabic and Amiri for Arabic-script content. See `languages/README.md` for translation instructions and testing notes.
