# ROT SEO – v0.1.0

Schlanke SEO-Basis für WordPress, ohne Abhängigkeit vom alten RBF Schema Manager.

## Funktionen

- Sidebar-Metabox **ROT SEO & Social** für öffentliche Post Types mit Admin-Oberfläche (Block-Editor und Classic Editor)
- Individueller SEO-Titel und Meta Description mit automatischen Fallbacks
- Open Graph Title, Description und Bild (WordPress-Mediathek; sonst Beitragsbild)
- X/Twitter-Card-Metadaten
- Noindex je Inhalt und per Post-Type-Default unter **ROT Settings → SEO**
- Bei Post-Type-Default `noindex` lässt sich ein einzelner Beitrag ausdrücklich ausnehmen
- WordPress-interne Title-, Robots- und Canonical-Mechanismen werden verwendet; kein zweites `<title>` und kein doppeltes Canonical-Tag

## Installation

Den Ordner `rot-seo` in `wp-content/plugins/` legen und **ROT SEO** aktivieren. Bestehendes RBF Schema Manager Plugin für einen späteren Schema-Umzug nicht gleichzeitig mit übertragenen Schema-Funktionen laufen lassen.

## Noindex-Prioritäten

1. Individuelles „Diese Seite auf noindex setzen“ → noindex
2. Individuelles „trotz Post-Type-Standard indexieren“ → hebt nur ROT SEO Post-Type-Default auf; kann WordPress-weites noindex nicht aufheben
3. Sonst Post-Type-Default → noindex oder WordPress-Standard

`noindex` wird über den WordPress-Filter `wp_robots` ausgegeben; auch Post-Type-Archive mit aktivem Default werden erfasst. Bei deaktivierter globaler Suchmaschinen-Sichtbarkeit in WordPress bleibt `noindex` weiterhin aktiv.

## Grenzen dieser ersten Version

- Schema.org-Modul aus RBF ist **noch nicht portiert**.
- ACF-JSON-Import ist **nicht Teil** dieses Plugins/Release.
- Keine XML-Sitemap, Redirects, SEO-Analyse oder Breadcrumbs. WordPress bietet eine native Sitemap.
- Metadaten gelten für Singular-Seiten; Listen/Taxonomien/Startseite mit „neueste Beiträge“ sind aktuell nicht mit eigenen SEO-Feldern ausgestattet.
- Externe Meta-/Robots-Erweiterungen und WordPress-SEO-/Sichtbarkeitseinstellungen können zusätzliche Vorgaben erzeugen. Ausgabe im Quellcode prüfen.

## Test vor Einsatz

1. Neue Seite mit SEO-Titel/Description erstellen, Quellcode und `<title>`, `og:*`, `twitter:*` kontrollieren.
2. Beitragsbild und individuelles OG-Bild testen (inkl. Entfernen).
3. Einzelseite auf noindex setzen, einmal wieder deaktivieren und den Head kontrollieren.
4. Einen Post Type auf Standard-noindex setzen; einzelne Ausnahme auf „indexieren“ setzen.
5. Post-Type-Archiv, Block-Editor und Classic Editor sowie WP-Sichtbarkeitseinstellung testen.
6. In Caching-Plugins / CDN den Cache nach Änderungen leeren.


## Changelog

### v0.1.2 – 2026-12-01
- Dokumentation und Changelog aktualisiert.
- Überflüssige Whitespaces bereinigt.
- Stabilisierter Release-Stand nach dem SEO-Description-Fix.

### v0.1.1 – 2026-12-01
- Fatal Error durch den ungültigen Aufruf von `strip_blocks()` behoben.

### v0.1.0
- Initial Release mit SEO-Titeln, Meta-Descriptions,
  Open Graph, Twitter Cards und Noindex-Steuerung.
