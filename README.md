# MGD WP-SEO-Tool

Ein eigenständiges, datensparsames WordPress-Plugin für einen Meta-Titel-/Meta-Beschreibungs-Check direkt auf der Website.

## Neu in 2.5.7

- Ist der Lizenzserver nicht erreichbar, bleibt Pro jetzt 7 Tage an. Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü.

## Neu in 2.5.6

- MGD Tools hat ein neues Design: Das Menü ist in Gruppen aufgeteilt, die Lizenz-Seite ist übersichtlicher.
- "Pro buchen" siehst du nur noch ohne Pro. Mit Pro gibt es "Konto verwalten".

## Funktionen

- Google- und Social-Vorschau mit frei wählbarer Vorschau-URL
- bewusster Social-Abruf: OG-Titel, OG-Beschreibung und `og:image` einer öffentlichen HTTPS-URL anzeigen
- OG-Titel und -Beschreibung bei Bedarf in den Entwurf übernehmen
- kopierbarer HTML-Meta-Block inklusive Open-Graph-Tags
- Zeichenrichtwerte sowie optionale Fokus-Keyword-Prüfung
- Kopieren der vorbereiteten Meta-Daten
- optionaler, ausschließlich lokaler Entwurf im Browser
- zugängliche Formulare und Statusmeldungen
- keine Datenbanktabellen und keine Tracker

## Installation

1. Den Ordner `mgd-wp-seo-tool` als ZIP archivieren.
2. In WordPress unter **Plugins → Installieren → Plugin hochladen** hochladen und aktivieren.
3. Auf der gewünschten Seite den Shortcode einfügen:

   ```text
   [mgd_wp_seo_tool]
   ```

   Für Divi eignet sich ein Text- oder Code-Modul. Optional kann eine Standard-URL gesetzt werden:

   ```text
   [mgd_wp_seo_tool url="https://michael-gahn.de/seo-beratung/"]
   ```

## Datenschutz und Grenzen

Alle Texteingaben werden im Browser verarbeitet. Erst über den Button **„Entwurf lokal speichern“** schreibt das Tool die Werte in den Local Storage dieses Browsers; **„Zurücksetzen“** entfernt sie wieder.

Die Funktion **„Socialdaten laden“** ist ein bewusster, optionaler Abruf: Sie sendet nur die eingegebene öffentliche HTTPS-URL an die WordPress-Installation. Diese liest daraus ausschließlich OG-Titel, OG-Beschreibung und `og:image`; weder der HTML-Inhalt noch Formulareingaben werden gespeichert oder an den Browser zurückgegeben. Das angezeigte OG-Bild lädt der Browser anschließend direkt von der Zielseite. Dabei erhält die Zielseite die IP-Adresse des Besuchers – genau wie bei einem gewöhnlich eingebundenen Bild.

Zum Schutz der WordPress-Installation sind nur öffentliche HTTPS-Ziele ohne Anmeldung und ohne Sonderport zugelassen. Interne, private und reservierte DNS-Adressen, Weiterleitungen sowie zu große oder nicht als HTML deklarierte Antworten werden abgewiesen. Abrufe sind pro Besucher kurzzeitig begrenzt und Ergebnisse für dieselbe URL werden für zwölf Stunden zwischengespeichert.

Die Suchvorschau bietet Google und Bing sowie Desktop und Mobil. Titel und Beschreibung werden entsprechend dem verfügbaren Platz visuell mit Auslassungspunkten gekürzt; Eingabe und kopierte Daten bleiben vollständig. Die Ansicht ist eine Annäherung, keine exakte Nachbildung. Die Längen-Hinweise sind lediglich Darstellungsrichtwerte. Suchmaschinen bestimmen die endgültige Anzeige dynamisch; das Tool verspricht deshalb weder Platzierung noch eine unveränderte Snippet-Ausgabe.

## Entwicklung und Prüfung

Das Plugin setzt WordPress 6.5 und PHP 8.1 voraus. Vor einer Live-Auslieferung sollten PHP-Syntax, WordPress-Coding-Standards und die Darstellung in der konkreten Divi-Installation geprüft werden.

## Hell und dunkel

Das Werkzeug passt sich Deinem Gerät an: Ist dort die dunkle Ansicht eingestellt, wird es dunkel. Die Suchvorschau bleibt weiß, wie bei Google und Bing.

## MGD Tools: Updates, An/Aus und Lizenz

Alles zum Plugin findest Du im WordPress-Menü unter **MGD Tools**.

- **Eigene Seite:** Unter **MGD Tools → WP-SEO-Tool** steht in kurzen Schritten, wie Du das Tool auf eine Seite bringst. Den Shortcode kannst Du dort anklicken und kopieren. Einstellungen gibt es nicht, es wird nichts gespeichert.

1. **Übersicht und Updates:** Hier siehst Du, ob eine neue Version da ist. Der Knopf **Jetzt prüfen** sucht selbst nach Updates. Er installiert nichts von allein.
2. **Aktivieren und Deaktivieren:** Jedes MGD-Plugin hat dort einen Schalter. So kannst Du das WP-SEO-Tool an- oder ausschalten, ohne die Plugin-Liste zu öffnen.
3. **Lizenz:** Dort steht je Plugin, ob es Free oder Pro ist und ob die Lizenz gültig ist. Das WP-SEO-Tool ist gratis und braucht keinen Schlüssel.

Vor einem Update ist eine Sicherung sinnvoll, zum Beispiel mit UpdraftPlus.

Das Release-Paket wird lokal mit folgendem Befehl erzeugt:

```bash
./tools/build-release.sh
```

Es landet unter `releases/` zusammen mit einer SHA-256-Prüfsumme. Das Paket
enthält ausschließlich die benötigten Plugin-Dateien, keine Git-Daten, lokalen
Arbeitsdateien, Tests oder Sicherungen.
# Werkzeuge ab 0.2.0

Sechs Tabs: Snippet, Social, URL-Audit, Struktur & Schema, Bilder & Links und Indexierung. Die gemeinsame URL-Leiste ist immer erreichbar. Pfeiltasten, Pos1 und Ende bedienen die Tab-Auswahl.

Die Analyse liest initiales HTML und den allgemeinen X-Robots-Tag. JavaScript-Inhalte, robots.txt, Sitemap, Linkziel-Erreichbarkeit und tatsächliche Google-Indexierung werden nicht geprüft. JSON-LD-Typen werden erkannt, aber nicht vollständig validiert. Leere Alt-Texte können bei dekorativen Bildern korrekt sein. Es werden keine Seiten automatisch geändert.

Noch auf der Roadmap: plattformspezifische Social-Ansichten und WordPress-weite Analysen.

Lokaler Funktionstest: `php tests/analyzer.php`. Vorschau: PHP-Server starten und `/tools/preview.php` öffnen. Echte AJAX-Abrufe benötigen WordPress; die lokale UI-Vorschau stellt diese nicht bereit.
# Generatoren ab 0.3.0

Unter „Struktur & Schema“ erzeugen Organisation, lokales Unternehmen und Artikel JSON-LD zum Kopieren. Alle Angaben müssen der tatsächlichen Seite entsprechen; doppelte oder widersprüchliche Markups sind zu vermeiden. Der Generator verändert keine Website und ersetzt keinen Schema- oder Rich-Results-Test. Der separate Tab „Kampagnenlink“ ergänzt UTM-Parameter lokal; keine personenbezogenen Daten in URLs eintragen.

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Dieses Plugin steht unter der [GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html). Den vollständigen Text enthält die Datei [LICENSE](LICENSE).

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->


## Lizenzvertrag und Dienste (Entwurf)

Lizenz: GPL-2.0-or-later, siehe `LICENSE`. Hinweise zu Marke, Namensnennung und dem offiziellen Update-Service: `MGD-HINWEISE.md`. Updates und Support gibt es optional über ein Konto auf https://theme.michael-gahn.de (Bedingungen: /nutzungsbedingungen, ab Veröffentlichung). Ohne Konto läuft das Produkt weiter.

_Entwurf, anwaltlich zu prüfen._
