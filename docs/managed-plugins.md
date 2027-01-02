# Verwaltete Plugins anpassen

Damit ein bestehendes MomentumLab-Plugin seine Updates vom Core bekommt, fügst du in `inc/updater.php` ganz am Anfang von `<prefix>_register_updater()` diese Zeilen ein:

```php
if ( apply_filters( 'mlab_core_manages_plugin', false, '<slug>' ) ) {
	return; // Updates kommen über MomentumLab Core.
}
```

Ersetze `<slug>` durch den Plugin-Slug, zum Beispiel `mlab-seo`.

Ist der Core aktiv und kennt das Plugin, richtet das Plugin keinen eigenen GitHub-Updater ein und zeigt keinen Token-Hinweis. Ohne Core läuft alles wie bisher.

Danach ein neues Release des Plugins erstellen.

## Neues Plugin: Name, Beschreibung und Übersetzung

Ein neues Plugin erscheint ohne weitere Arbeit auf der Seite «Plugins». Name und Kurzbeschreibung kommen dann vom Lizenzserver, der sie ab Version 0.13.0 aus der `readme.txt` des neuesten Releases liest. Diese Texte gibt es nur in einer Sprache.

**Für alle Sprachen braucht jedes neue Plugin einen Eintrag im Core samt `.po`-Übersetzung:**

1. In `inc/class-product-info.php` unter `known()` eine Zeile ergänzen: Slug, Name ohne «MomentumLab», ein Satz auf Englisch in `__()`, [Dashicon](https://developer.wordpress.org/resource/dashicons/) ohne Präfix.
2. Übersetzungsvorlage und Sprachdateien nachführen:

   ```
   wp i18n make-pot . languages/mlab-core.pot --exclude=lib,tests,vendor
   wp i18n update-po languages/mlab-core.pot languages/
   ```

3. Den neuen Satz in allen drei Dateien übersetzen: `mlab-core-de_CH.po`, `mlab-core-fr_FR.po` und `mlab-core-it_IT.po`. Englisch ist die Ausgangssprache und braucht keine Datei. Jede Datei gilt für alle Regionen ihrer Sprache (`inc/class-language.php`).
4. Die Dateien erzeugen, die WordPress lädt:

   ```
   wp i18n make-mo languages
   wp i18n make-php languages
   ```

5. Version erhöhen und Core veröffentlichen.

Für Plugins mit Eintrag gelten immer die Texte im Core, auch wenn im Lizenzserver etwas anderes steht.
