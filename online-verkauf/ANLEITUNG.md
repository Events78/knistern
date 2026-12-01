# Knistern online stellen

Diese Anleitung führt dich in sieben Schritten vom ZIP-Ordner zur fertigen Seite mit kostenloser Grundversion und bezahlter Vollversion.

## Was im Paket steckt

| Datei oder Ordner | Zweck |
|---|---|
| index.html | Das Spiel mit Grundversion, Vollversion, Altersabfrage und App-Funktion |
| install.html | Installationshilfe für iPhone, iPad, Android und Computer, nimmt den Freischaltcode aus dem Link mit |
| kaufen.html | Verkaufsseite für die Vollversion |
| impressum.html, datenschutz.html, agb.html | Vorlagen für die Rechtstexte, markierte Stellen ausfüllen |
| manifest.webmanifest, sw.js, icons/ | Damit sich das Spiel wie eine App installieren lässt und offline läuft |
| fonts/, lib/ | Schriften und Lesehilfen für Word und PDF, liegen auf eurem Server statt bei Google oder anderen Anbietern |
| api/ | Prüfung der Freischaltcodes und Verwaltungsseite |
| .htaccess | Server-Einstellungen für Apache (HTTPS, Dateitypen, Schutz) |

## 1. Webspace und Domain

Du brauchst einen Webspace mit PHP 8 und HTTPS (SSL-Zertifikat), zum Beispiel bei einem deutschen Hoster. Lies vorher in den AGB des Hosters nach, ob erotische Inhalte für Erwachsene erlaubt sind. HTTPS ist Pflicht, sonst funktionieren App-Installation und Offline-Betrieb nicht.

## 2. Passwort festlegen

Öffne `api/config.php` in einem Texteditor und ersetze `BITTE-AENDERN-langes-geheimes-Passwort` durch ein eigenes Passwort mit mindestens 16 Zeichen. Solange das nicht passiert ist, bleibt die Verwaltungsseite gesperrt. In derselben Datei stellst du ein, auf wie vielen Geräten ein Code gleichzeitig gelten darf (Standard: 3).

## 3. Kaufseite und Kontakt anpassen

In `kaufen.html` die markierten Stellen ausfüllen: Preis und E-Mail-Adresse. Die E-Mail-Adresse steht auch im Link des Knopfes „Vollversion bestellen“. Wenn eure Kaufseite woanders liegt, in `index.html` nach `buy:"kaufen.html"` suchen und die Adresse ersetzen.

## 4. Rechtstexte

`impressum.html`, `datenschutz.html` und `agb.html` sind Vorlagen. Alle markierten Stellen ausfüllen und von einer Fachperson prüfen lassen. Die Beschreibung, wie das Spiel mit Daten umgeht, steht schon in der Datenschutz-Vorlage und stimmt mit dem Programm überein.

## 5. Hochladen

Den kompletten Inhalt des Ordners per FTP oder über den Dateimanager des Hosters in das Hauptverzeichnis der Domain laden. Wichtig: auch die versteckte Datei `.htaccess` und die Datei `api/data/.htaccess` mitnehmen. Der Ordner `api/data` muss für PHP beschreibbar sein (meist automatisch, sonst Rechte 750 oder 755).

## 6. Codes erstellen und testen

1. `https://eure-domain.de/api/admin.php` öffnen und mit dem Passwort anmelden.
2. Einen Testcode erstellen. Codes werden nur einmal angezeigt, also gleich kopieren.
3. Das Spiel öffnen, „Vollversion freischalten“ tippen und den Code eingeben.
4. In der Verwaltung prüfen, ob beim Code jetzt „1 / 3“ Geräte steht.

In der Verwaltung kannst du Geräte eines Codes zurücksetzen (wenn jemand ein neues Handy hat) oder Codes sperren.

## 7. Verkaufen

Ablauf für den Anfang: Kunde schreibt eine E-Mail, du schickst die Zahlungsdaten, nach Zahlungseingang erstellst du in der Verwaltung einen Code mit Notiz (Name oder Bestellnummer). Die Verwaltung zeigt dir zu jedem neuen Code einen fertigen Installationslink, etwa `https://eure-domain.de/install.html#code=KN-XXXX-XXXX-XXXX`. Diesen Link schickst du per E-Mail. Der Käufer öffnet ihn, sieht seinen Code, installiert Knistern mit zwei Tipps als App, und beim Freischalten ist der Code schon eingetragen. Der Teil nach `#` wird nicht an den Server übertragen und taucht deshalb in keinem Protokoll auf.

Später lässt sich das an einen Zahlungsanbieter anbinden, der Erwachseneninhalte erlaubt.

## Installation als App

Die Seite `install.html` erkennt das Gerät und zeigt die passende Anleitung: auf Android und am Computer mit Chrome oder Edge einen echten Installieren-Knopf, auf iPhone und iPad die Schritte über „Teilen“ und „Zum Home-Bildschirm“ mit Hinweis-Pfeil. Im Spiel selbst weist ein Kasten „Als App installieren“ darauf hin, solange Knistern noch im Browser läuft. Eine Installationsdatei für iPhone gibt es nicht, Apple lässt das außerhalb des App Stores nicht zu. Die Web-App ist der Weg, der auf allen Geräten funktioniert.

## Grundversion und Vollversion

| Grundversion (kostenlos) | Vollversion |
|---|---|
| Stufe 1 Flirt und Stufe 2 Prickelnd | zusätzlich Stufe 3 Heiß und Mutproben bis Stufe 3 |
| Klassisch, Paarduell, Speed-Dating, Wellness | Partnertausch |
| Kategorien Samtpfoten, Flüsterpost, Kopfkino | zusätzlich Seidenbänder, Machtspiele, Bühne frei, Große Runde |
| eigene Karten schreiben | geheime Wünsche, eigene Pakete hochladen (Text, Word, PDF, RTF) |

Welche Kategorien frei sind, steht in `index.html` bei `const FREEP=`.

## Updates einspielen

Wenn du `index.html` später austauschst, in `sw.js` die Zeile `const VERSION = "knistern-v2";` hochzählen (v3, v4 …). Dann holen sich installierte Geräte die neue Version beim nächsten Öffnen mit Internet.

## Gut zu wissen

- Die Freischaltung wird auf dem Gerät gespeichert und funktioniert danach auch offline. Wer sich mit Technik auskennt, kann die Sperre im Browser umgehen. Für ein Spiel in dieser Preisklasse ist das üblich, der Server verhindert vor allem, dass ein Code an viele Leute weitergegeben wird.
- Pro IP-Adresse sind 20 Fehlversuche pro Stunde erlaubt, danach wird kurz gesperrt.
- Codes werden auf dem Server nur als Prüfsumme gespeichert. Selbst wer die Datei in die Hände bekäme, könnte keine Codes daraus lesen.
- Die Seite ist für Suchmaschinen gesperrt (`noindex` in index.html). Für die Werbung ist `kaufen.html` gedacht, die Suchmaschinen finden dürfen.
