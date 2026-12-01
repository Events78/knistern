# Knistern per E-Mail verkaufen

Mit dem Lizenzgenerator erstellst du für jeden Käufer eine persönliche Spieldatei. Die Datei wird per Mail verschickt, läuft ohne Internet und ohne Server und ist gegen Weitergabe geschützt.

## So funktioniert der Schutz

| Schutz | Was er bewirkt |
|---|---|
| Name im Spiel | Jede Datei zeigt „Lizenziert für …“ mit dem Namen des Käufers. Wer sie weitergibt, gibt sichtbar seinen Namen mit. |
| Digitale Signatur | Die Lizenzdaten sind mit deinem geheimen Schlüssel signiert. Wird der Name oder eine Einstellung in der Datei geändert, startet sie nicht mehr. |
| Geräte-Aktivierung | Beim ersten Öffnen zeigt das Spiel einen Gerätecode. Erst mit deinem Aktivierungscode startet es. Du legst fest, wie viele Geräte ein Käufer freischalten darf. |

Ein absoluter Kopierschutz ist bei einer verschickten Datei nicht möglich. Wer sich gut mit Programmierung auskennt, kann jede Prüfung im Browser umgehen. Gegen das normale Weiterleiten an Freunde wirken Namensaufdruck und Aktivierung aber zuverlässig.

## Einmalig einrichten

1. `Knistern-Lizenzgenerator.html` auf deinem eigenen Laptop oder PC speichern und mit Chrome, Edge oder Firefox öffnen.
2. „Neuen Schlüssel erzeugen“ klicken. Der Browser speichert die Datei `knistern-schluessel-GEHEIM.json`. Diese Datei an einem sicheren Ort aufbewahren, zum Beispiel auf einem USB-Stick, und nie weitergeben.
3. Deine Kontakt-E-Mail eintragen. Sie erscheint im Aktivierungsfenster der Käufer.

Den Generator immer im selben Browser öffnen, dort merkt er sich Schlüssel und Verkaufsliste. Auf einem anderen Rechner zuerst „Sicherung laden“ wählen und die Schlüsseldatei einlesen.

## Pro Verkauf

1. Namen des Käufers, E-Mail und Bestellnummer eintragen und „Persönliche Spieldatei erstellen“ klicken.
2. Die Datei `Knistern-Name.html` wird gespeichert. Der Generator schlägt dir einen fertigen Mailtext vor.
3. Datei an die Mail anhängen und verschicken.
4. Der Käufer schickt dir seinen Gerätecode. Du trägst ihn unter „Gerät freischalten“ ein und schickst den erzeugten Antworttext zurück.

In der Verkaufsliste siehst du alle Käufer und wie viele Geräte sie aktiviert haben. Dort kannst du die Gerätezahl erhöhen oder die Geräte eines Käufers zurücksetzen, zum Beispiel nach einem Handywechsel. „Als CSV speichern“ exportiert die Liste für deine Buchhaltung.

## Was Käufer wissen sollten

- Am zuverlässigsten läuft die Datei auf Laptop, PC oder Mac in Chrome, Edge, Firefox oder Safari.
- Auf Smartphones hängt es vom Gerät ab. Viele Handys öffnen HTML-Anhänge nur in einer Vorschau, in der das Spiel nicht richtig läuft oder sich Einstellungen nicht merkt. Für Handys ist die Online-Fassung besser geeignet.
- Wer die Browserdaten löscht, muss das Gerät neu aktivieren. Dafür in der Verkaufsliste einfach einen weiteren Platz freigeben.
- Word- und PDF-Pakete brauchen beim Hochladen einmal Internet. Textdateien und alles andere funktionieren offline.

## Wichtig

Schlüssel verloren heißt: Für bereits verkaufte Dateien kannst du keine Geräte mehr freischalten. Also die Schlüsseldatei sichern.
