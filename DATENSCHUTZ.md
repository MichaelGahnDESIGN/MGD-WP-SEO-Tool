# Datenschutz: MGD WP-SEO-Tool für WordPress

**Entwurf, bitte anwaltlich prüfen lassen.**

Stand: Code vom 13.12.2026 (eingebauter MGD-Baukasten 1.37.0).
Hier steht nur, was im Programmcode zu sehen ist. Was die Server der Gegenseite mit den Daten machen, ist nicht geprüft.

Es gibt schon Hinweise in der [README, Abschnitt "Datenschutz und Grenzen"](README.md#datenschutz-und-grenzen) und in [SECURITY.md](SECURITY.md#datenschutz). Diese Datei ergänzt sie. Achtung: SECURITY.md nennt für die Update-Prüfung nur GitHub. Der Code fragt auch `theme.michael-gahn.de` (Abschnitt 4).

## 1. Kurz gesagt

- Ein Werkzeug auf deiner Website, mit dem Besucher Seitentitel und Beschreibungen ausprobieren können.
- Die Texte bleiben im Browser. Es werden keine Cookies gesetzt.
- Nur "Socialdaten laden" und das angezeigte Vorschaubild verbinden nach außen.
- Verwaltung: Der eingebaute Baukasten verbindet sich mit `theme.michael-gahn.de`. Automatische Updates sind **ab Werk aus**, erst nach dem Einschalten meldet sich das Plugin dort an.

## 2. Website-Besucher

| Wann | Was passiert |
|---|---|
| Text eintippen | Verarbeitung nur im Browser |
| Klick "Entwurf lokal speichern" | Werte werden im `localStorage` des Browsers gespeichert, "Zurücksetzen" entfernt sie |
| Klick "Socialdaten laden" | Die eingegebene Adresse geht an **deinen** Server. Dieser ruft die Zielseite ab (die Zielseite sieht deinen Server, nicht den Besucher) |
| Vorschaubild erscheint | Der Browser lädt das Bild **direkt** von der Zielseite. Diese sieht die IP-Adresse des Besuchers |

## 3. Was gespeichert wird

| Ort | Inhalt | Dauer |
|---|---|---|
| Zwischenspeicher `mgd_wp_seo_v2_...` | Angaben der abgerufenen Seite (Titel, Beschreibung, Bild-Adresse, Kennzahlen) | 12 Stunden |
| Zwischenspeicher `mgd_wp_seo_rate_...` | Anzahl Abrufe je Besucher, nur als Prüfwert der IP | 1 Minute |

Beim Löschen des Plugins läuft der Zwischenspeicher von selbst ab.

## 4. Eingebauter MGD-Baukasten (gilt für die Verwaltung)

### 4.1 Verbindungen

Bei jeder Verbindung sieht die Gegenseite technisch die IP-Adresse deines Webservers.

| Wann | Ziel | Was wird gesendet |
|---|---|---|
| Automatische Updates, nur wenn du sie einschaltest. Beim Einschalten, dann höchstens einmal am Tag im Verwaltungsbereich, außerdem bei der Update-Suche | `https://theme.michael-gahn.de/api/v1/updates/mgd-wp-seo-tool-wordpress.json` | zufällige Installations-ID, Plattform (`wordpress`), Domain der Website, Plugin-Version, nach der ersten Meldung ein Installations-Schlüssel, Kennung `MGDInstallClient` |
| Klick auf „Jetzt prüfen“ (geht auch mit ausgeschaltetem Schalter) oder Ausfall des Dienstes | `https://theme.michael-gahn.de/plugin-updates/mgd-wp-seo-tool-wordpress.json` | keine Angaben zur Website, nur die Kennung des Programms |
| Automatische Updates ausschalten oder Plugin löschen | `https://theme.michael-gahn.de/api/v1/installs` | Löschauftrag mit Produktname, Installations-ID und Schlüssel |
| Update installieren | `https://theme.michael-gahn.de/download/paket/…`, ersatzweise `github.com` (Release-Datei, ggf. Weiterleitung zum GitHub-Dateiserver) | theme.michael-gahn.de: nur eine neutrale Kennung. GitHub: Standard-Kennung von WordPress (enthält üblicherweise WordPress-Version und Adresse der Website) |
| Liste "Weitere Plugins" (MGD Tools, Zwischenspeicher 15 Minuten) | `https://theme.michael-gahn.de/api/v1/recommendations/wordpress.json` | keine Angaben zur Website, nur Kennung `MGDKit` mit Plattform |
| Bilder zur Liste | `https://theme.michael-gahn.de/uploads/catalog/` | Dein Server holt die Bilder und speichert Kopien. Der Browser lädt nur diese Kopien. Standard-Kennung von WordPress |
| Klick auf "Installieren" in der Liste | `https://theme.michael-gahn.de/api/v1/updates/<produkt>.json`, danach `github.com` | Standard-Kennung von WordPress |
| Konto-Status. Nur wenn schon ein Installations-Schlüssel da ist, beim Öffnen von MGD Tools bzw. der Update-Seite | `https://theme.michael-gahn.de/api/connect/status` | Produktname, Installations-ID, Schlüssel |
| Konto verbinden oder trennen (nur auf Klick) | `https://theme.michael-gahn.de/api/connect/...`, danach öffnet sich `theme.michael-gahn.de/app/verbinden` im Browser | Produktname, Installations-ID, Schlüssel, Einmal-Code. Zum Nachweis der Domain ruft die Gegenseite kurz deine Website auf |

Eingaben aus dem Werkzeug werden dabei nicht gesendet.
Automatische Updates schaltest du unter MGD Tools ein und aus. Ab Werk sind sie aus, auch wenn früher „Automatische Updates“ an war.
Laut Kommentar im Code werden Einträge auf dem Server nach 12 Monaten ohne Meldung gelöscht (nicht geprüft).

### 4.2 Speicherung in deiner WordPress-Datenbank

| Ort | Inhalt | Beim Löschen des Plugins |
|---|---|---|
| `mgd_install_mgd_wp_seo_tool_wordpress` | Schalter, Installations-ID, Schlüssel, Zeit der letzten Meldung | wird gelöscht |
| `mgd_kit_upd_ok_...`, `mgd_kit_upd_fail_...`, `mgd_kit_ver_...`, `mgd_kit_cleanup_...`, `mgd_kit_rec_...` | Zeitpunkte, Versionsstand, Zwischenspeicher der Plugin-Liste | wird gelöscht |
| kurzlebige Zwischenspeicher (Transients) | Update-Daten, Hinweise, Konto-Status (10 Minuten), Prüfwort (5 Minuten) | laufen von selbst ab |
| `mgd_tools_accent`, `mgd_tools_colors`, `mgd_tools_license`, `mgd_tools_moved_seen` | gemeinsame Einstellungen aller MGD-Plugins | bleibt stehen |
| Benutzer-Felder `mgd_tools_colors_recent`, `mgd_tools_notice_hidden` | zuletzt benutzte Farben, Zeitpunkt "Hinweis ausgeblendet" | bleibt stehen |
| Ordner `uploads/mgd-kit-catalog` | Kopien der Katalog-Bilder | bleibt stehen (alte Bilder werden nach 14 Tagen aufgeräumt) |

## 5. Cookies und Browser-Speicher

- Website-Besucher: keine Cookies. `localStorage` nur nach Klick auf "Entwurf lokal speichern".
- Nur im Verwaltungsbereich: `localStorage` mit dem Eintrag `mgd-mode` (helle oder dunkle Ansicht), als Ersatz auch `mgd-color` (Farbwahl).

## 6. Nicht geprüft

- Speicherdauer und Verwendung der Daten auf `theme.michael-gahn.de` und bei GitHub.
- Ob ein Vertrag zur Auftragsverarbeitung nötig ist.

## 7. Textbaustein für deine Datenschutzerklärung

> **SEO-Werkzeug**
> Verantwortlich: [Name und Anschrift]
> Auf unserer Website kannst du ein Werkzeug für Seitentitel und Beschreibungen nutzen. Deine Eingaben werden in deinem Browser verarbeitet und nur auf deinen Klick dort gespeichert. Lädst du Vorschaudaten einer Adresse, ruft unser Server diese Seite ab und merkt sich das Ergebnis für 12 Stunden. Zum Schutz vor Missbrauch wird kurzzeitig ein Prüfwert deiner IP-Adresse gespeichert. Ein angezeigtes Vorschaubild lädt dein Browser direkt von der Zielseite; diese erhält dabei deine IP-Adresse.
> Rechtsgrundlage: [bitte prüfen lassen, zum Beispiel Art. 6 Abs. 1 Buchst. f DSGVO].
