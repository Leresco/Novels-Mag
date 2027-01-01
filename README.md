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

## Project status
The initial feature set is committed, including homepage presets, advertisement widget areas, custom widgets, archive and single-post templates, Customizer controls, typography, color modes, footer settings, starter content, SEO fallbacks, translation foundations and RTL styling. Some advanced features remain foundations rather than complete integrations; see the limitations below and test on a staging WordPress site before production use.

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

## Final validation and packaging

A GitHub Actions workflow at `.github/workflows/theme-package.yml` runs PHP syntax checks on PHP 7.4 and 8.2 for pushes and pull requests to `main`. On pushes to `main`, it also builds `novels-mag-pro.zip` with the theme inside a correctly named `novels-mag-pro/` directory and uploads it as the `novels-mag-pro-wordpress-theme` workflow artifact for 14 days.

To retrieve the generated installable ZIP after the workflow succeeds:

1. Open the repository's **Actions** tab.
2. Open the latest successful **Theme validation and package** run.
3. Download the **novels-mag-pro-wordpress-theme** artifact.
4. In WordPress, open **Appearance → Themes → Add New → Upload Theme**, select the ZIP, install and activate it.

You can also download GitHub's source archive from the repository's Code menu. The Actions artifact is preferred because it contains only the packaged theme directory.

## Release testing checklist

- Install and activate on a clean WordPress staging site.
- Check desktop, tablet and mobile navigation and dropdown menus.
- Check each homepage preset and archive layout.
- Test single posts, pages, comments, search and pagination.
- Test widget and advertisement placements with real content.
- Test light/dark mode and all Customizer controls.
- Test Hausa locale and an RTL locale such as Arabic.
- Validate HTML, structured data, accessibility and responsive behavior.
- Test with a supported SEO plugin enabled to check for duplicate metadata.
- Confirm AdSense or other ad code with the relevant provider.

PHP lint in GitHub Actions checks syntax only. It does not replace WordPress runtime testing, Theme Check, accessibility review, browser testing or hosting-specific performance tests.

## Known release-candidate limitations

- Breaking-news ticker currently displays placeholder copy; it is not yet populated dynamically from posts.
- The theme's starter content is WordPress native Starter Content, not a full one-click demo importer.
- Some Adore Widgets have basic display behavior; carousel and tab/filter widgets still need richer interactive behavior.
- The translation POT file is a starter catalogue and must be fully extracted and translated before publishing language packs.
- RTL CSS needs review on real Arabic-language content and devices.
- Theme SEO fallback output is intentionally disabled when supported SEO plugins are detected; verify the active plugin configuration.
