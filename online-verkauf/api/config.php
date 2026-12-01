<?php
// ============================================================
//  Knistern: Einstellungen für die Codeprüfung
//  Diese Datei VOR dem Hochladen anpassen.
// ============================================================

// Passwort für die Verwaltungsseite admin.php.
// Bitte ein langes, eigenes Passwort eintragen (mindestens 16 Zeichen).
const ADMIN_PASSWORD = 'BITTE-AENDERN-langes-geheimes-Passwort';

// Auf wie vielen Geräten darf ein Code gleichzeitig aktiv sein?
const MAX_DEVICES = 3;

// Wie viele Freischaltversuche pro IP-Adresse und Stunde?
const MAX_ATTEMPTS_PER_HOUR = 20;

// Wo die Codes gespeichert werden. Die Datei ist doppelt geschützt: per .htaccess und durch eine PHP-Schutzzeile.
const DATA_FILE = __DIR__ . '/data/codes.php';
