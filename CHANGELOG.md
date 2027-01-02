# Changelog

## 0.6.2 — 2027-01-02

- Der Link „Nach Update suchen“ auf der Plugin-Seite von WordPress erscheint jetzt auch in den Schweizer Regionen auf Deutsch, Französisch oder Italienisch.

## 0.6.1 — 2027-01-02

- Deutsch, Französisch und Italienisch gelten jetzt für jede Region, zum Beispiel „Deutsch (Schweiz, Du)“ oder „Französisch (Schweiz)“. Bisher erschien dort Englisch.
- Jede andere Sprache zeigt Englisch.
- Deutsch gibt es nur noch einmal, in Schweizer Schreibweise.

## 0.6.0 — 2027-01-02

- Die Seite „Plugins“ ist neu eine schlanke Liste: jedes Plugin mit Symbol, verständlichem Namen und einem Satz, was es macht, auf Deutsch, Englisch, Französisch und Italienisch.
- Ist ein Filter leer, sagt die Seite das in einem Satz.

## 0.5.3 — 2027-01-01

- Neue Versionen der MomentumLab-Plugins erscheinen jetzt nach wenigen Minuten in der Update-Liste von WordPress (Lizenz-Bibliothek 1.2.0).

## 0.5.2 — 2026-11-10

- Korrekte Plugin-Version in den Übersetzungsdateien.

## 0.5.1 — 2026-11-10

- Lizenz-Änderungen auf dem MomentumLab-Lizenzserver kommen jetzt sofort an (Lizenz-Bibliothek 1.1.0).

## 0.5.0 — 2026-11-10

- Neues Design: Übersicht mit Lizenz, Website-Gesundheit, Plugins und einer Liste „Zu tun“ mit direkten Links. Plugins mit Schalter, Gesundheit und Einstellungen auf eigenen Seiten, auf dem Handy bedienbar.
- Neues Menü „MomentumLab“ mit eigenem Symbol. Kleine MomentumLab-Plugins erscheinen darunter (mlab_core_add_page()), MomentumLab SEO direkt darunter.
- Ein Lizenzschlüssel für alle MomentumLab-Plugins: der Core nutzt den gemeinsamen MomentumLab License Client. Ein gespeicherter Schlüssel wird übernommen. Andere Plugins verlinken für den Schlüssel auf die Einstellungen des Core.
- Freischaltungen ohne Download (z. B. SEO Pro) erscheinen unter „Enthaltene Freischaltungen“.
- Englisch ist die Quellsprache, mit Übersetzungen auf Deutsch (Deutschland und Schweiz), Französisch und Italienisch.

## 0.4.2 — 2026-10-25

- Für Entwickler: mlab_core_product_unlocked() sagt, ob die Lizenz dieser Website ein Produkt freischaltet, zum Beispiel die Pro-Funktionen von MomentumLab Social Wall.

## 0.4.1 — 2026-10-23

- Updates über GitHub funktionieren wieder zuverlässig: Ein Teil der Update-Bibliothek fehlte im Installationspaket.

## 0.4.0 — 2026-10-22

- Website-Gesundheit: jeden Morgen um 06:00 prüft Core, ob die Startseite antwortet, wie lange das SSL-Zertifikat gilt, welche Updates anstehen, ob PHP-Fehler im debug.log stehen, wann das letzte Backup lief (UpdraftPlus, Jetpack) und ob auffällig viele 404 auftreten (MomentumLab SEO). Ergebnis auf der Seite MomentumLab, Knopf «Jetzt prüfen». Alarm per E-Mail bei einem neuen Problem, höchstens einmal pro Tag und Problem; Empfänger leer = aus. Für Entwickler: mlab_core_health() und der Filter mlab_core_health_checks.

## 0.3.0 — 2026-10-21

- Für Entwickler: verschlüsselter Speicher für Zugangsdaten anderer MomentumLab-Plugins (mlab_core_secret_set, mlab_core_secret_get, mlab_core_secret_exists), gleiche Verschlüsselung wie die GitHub-Tokens. MomentumLab Insights speichert darin den Google-Zugang.

## 0.2.0 — 2026-10-21

- GitHub-Zugang für Updates: Lese-Tokens für private Repositories von MomentumLab im Backend eintragen (MomentumLab › GitHub-Zugang), pro Organisation oder pro Repository. Die Tokens werden mit den Sicherheitsschlüsseln der Website verschlüsselt gespeichert und nie angezeigt, nur die letzten vier Zeichen. «Verbindung testen» zeigt, ob GitHub das Token annimmt, und das Ablaufdatum.
- Die Konstante MLAB_GITHUB_TOKEN in der wp-config.php hat Vorrang und gilt für alle Repositories.
- Für Entwickler: Plugins und Themes holen das Token über den Filter mlab_github_token (zweiter Parameter: owner/repo) und behalten ihre eigene Konstante als Ersatz.

## 0.1.0 — 2026-10-17

- Erste Version: Lizenzschlüssel eingeben und MomentumLab-Plugins als Karten installieren, aktivieren und ausschalten.
- Updates erscheinen im normalen WordPress-Update-Bereich.
- Ein abgelaufenes Abo oder ein nicht erreichbarer Server schaltet nie ein Plugin aus.
