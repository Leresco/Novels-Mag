# Translation guide

Novels Mag Pro uses the WordPress text domain `novels-mag`. The theme loads translation files from this directory.

## Creating a translation

1. Open `languages/novels-mag.pot` in Poedit or another gettext editor.
2. Create a translation for your locale, for example:
   - Hausa: `ha_NG.po`
   - Arabic: `ar.po`
   - French: `fr_FR.po`
3. Translate each source string and save the compiled `.mo` file beside the `.po` file.
4. Install the files in this theme's `languages` directory, or use a translation management plugin such as Loco Translate.
5. Set the site language under **Settings → General → Site Language**.

The included POT is a starter catalogue of common theme interface strings. For a complete catalogue, scan the theme source with WP-CLI `wp i18n make-pot` or Poedit before distributing translations.

## Right-to-left languages

WordPress sets the document language and direction through `language_attributes()`. When the active locale is RTL, the theme automatically loads `assets/css/rtl.css`. Test Arabic and other RTL locales on desktop and mobile, including dropdown menus, widgets, forms, pagination and single-post layouts.

## Font choices

The Typography & Fonts Customizer includes Cairo, Tajawal, Noto Sans Arabic and Amiri in addition to the existing Latin-friendly font choices. Choose a font that supports the scripts used by your site's content.
