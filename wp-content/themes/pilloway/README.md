# Pilloway standalone theme

Pilloway owns its templates, template parts, patterns, navigation renderer, brand landing pages, styles and assets. No parent theme is required. WordPress should report both stylesheet and template as pilloway.

Base theme code and bundled assets originate from Twenty Twenty-Five 1.5, licensed under GPL v2 or later; see readme.txt and the attribution headers in bundled sources. Legacy pattern and binding identifiers remain for compatibility with saved WordPress content. They do not require Twenty Twenty-Five to be installed.

After importing the database and uploads, run the repository script scripts/migrate-pilloway-theme.php (first without arguments for a dry run, then with --apply). It transfers missing theme settings, template associations, editor global styles and Additional CSS while retaining the old records. Never overwrite the live production database with the development database after new customer orders arrive.

The theme header specifies its own Update URI, so a WordPress.org theme with the same name cannot overwrite it. Keep Pilloway code backed up in your deployment repository. Content, menus, reusable blocks, global styles and orders still live in the database; uploaded media live in uploads.
