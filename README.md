# Knistern

Partyspiel für Paare und Gruppen, als Web-App für Handy und PC. Eine einzelne HTML-Datei, läuft im Browser und offline.

## Fassungen

| Ordner | Fassung | Wofür |
|---|---|---|
| `index.html` | Freie Fassung | Volle App ohne Kauf und ohne Lizenzschlüssel. Anleitung in `ANLEITUNG-frei.html`. |
| `online-verkauf/` | Online-Paket | Verkauf über die eigene Website mit Aktivierungscodes. Braucht Webhosting mit PHP. Anleitung in `online-verkauf/ANLEITUNG.md`. |
| `email-verkauf/` | E-Mail-Verkauf | Verkauf ohne eigenen Server: Käufer bekommen die Datei mit signiertem Lizenzschlüssel per Mail. Anleitung in `email-verkauf/ANLEITUNG-LESEN-ZUERST.html`. |
| `quelle/` | Quelltext | `knistern.html` ist die gemeinsame Grundlage. `build_online.py` erzeugt daraus `online-verkauf/index.html`, `build_email.py` die Vorlage für den E-Mail-Verkauf. |

## Wichtig vor dem Einsatz

- **Admin-Passwort:** In `online-verkauf/api/config.php` steht ein Platzhalter. Vor dem Hochladen ein eigenes langes Passwort eintragen und dieses Passwort nie ins Repository committen.
- **Daten:** Die Codedatei `online-verkauf/api/data/codes.php` entsteht erst auf dem Server und ist per `.gitignore` ausgeschlossen.
- **Lizenzgenerator:** Der private Schlüssel aus `email-verkauf/Knistern-Lizenzgenerator.html` wird im Browser erzeugt und dort gespeichert. Er gehört nicht in dieses Repository. Unbedingt sichern, sonst lassen sich keine neuen Lizenzen mehr ausstellen.
- **Eigene Karten:** Explizite Kartentexte sind nicht enthalten. Sie werden in der App über Import eingespielt.
- **Rechtstexte:** `impressum.html`, `datenschutz.html` und `agb.html` im Online-Paket sind Vorlagen und müssen vor dem Start ausgefüllt und rechtlich geprüft werden.

## GitHub Pages

Die freie Fassung liegt als `index.html` im Hauptordner und könnte über GitHub Pages veröffentlicht werden. Dann ist sie für alle frei spielbar. Wenn Knistern verkauft werden soll, das Repository privat lassen und Pages nicht aktivieren. Das Online-Paket läuft auf GitHub Pages nicht, weil es PHP braucht.

## Neu erzeugen

```bash
python3 quelle/build_online.py   # schreibt online-verkauf/index.html
python3 quelle/build_email.py    # schreibt email-verkauf/vorlage.html
```

Hinweis: Die mitgelieferte `email-verkauf/vorlage.html` ist der zuletzt ausgelieferte Stand. Ein neuer Lauf von `build_email.py` erzeugt eine leicht abweichende Datei und sollte vor dem Verkauf getestet werden.

Bibliotheken: mammoth.js und pdf.js (Lizenzen in `online-verkauf/lib/`), Schriften Fraunces und Plus Jakarta Sans (SIL Open Font License, in `online-verkauf/fonts/`).

© Holger. Alle Rechte vorbehalten.
