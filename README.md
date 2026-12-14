# [ESeCom] Editor Fonts

WordPress-Plugin: macht die Schriften klassischer Themes (Kadence) im Block-Editor auswählbar; eigene Schriftdateien werden lokal eingebunden. Veröffentlichung auf WordPress.org als `esecom-editor-fonts`.

## Entwicklung

- Testumgebung: ddev-Projekt `wp-speisekarte` (Ordner `../wp-speisekarte`), dieses Plugin ist dort per `.ddev/docker-compose.weitere-plugins.yaml` eingehängt.
- `composer install`, dann `composer lint` (WordPress Coding Standards).
- Übersetzungen: `wp i18n make-pot . languages/esecom-editor-fonts.pot`, de_DE und de_DE_formal pflegen, `msgfmt`, `wp i18n make-json languages --no-purge`.
- Release: `bin/build.sh` → `dist/esecom-editor-fonts.zip`.

## Aufbau

- `includes/class-fonts.php` – sammelt Schriften (Kadence-Customizer + eigene) und trägt sie über `wp_theme_json_data_theme` ein. WordPress erzeugt daraus die Auswahl im Editor und die `@font-face`-Regeln.
- `includes/class-settings.php` – Option `esecom_editor_fonts` (`kadence`, `fonts`).
- `includes/class-uploads.php` – Schriftdateien in der Mediathek, nur für Admins, mit Signaturprüfung.
- `admin/class-admin.php` – Design → Editor-Schriften.
