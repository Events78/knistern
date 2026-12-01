<?php
// Prüft einen Freischaltcode und registriert das Gerät.
// Anfrage: POST JSON {"code": "KN-XXXX-XXXX-XXXX", "device": "<Geräte-ID>"}
// Antwort: {"ok": true, "plan": "voll"} oder {"ok": false, "msg": "..."}
require __DIR__ . '/lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok' => false, 'msg' => 'Nur POST erlaubt.'], 405);

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) json_out(['ok' => false, 'msg' => 'Ungültige Anfrage.'], 400);

$code = normalize_code((string)($in['code'] ?? ''));
$device = preg_replace('/[^a-zA-Z0-9-]/', '', (string)($in['device'] ?? ''));
if (strlen($code) !== 12 || strlen($device) < 8 || strlen($device) > 64) {
    json_out(['ok' => false, 'msg' => 'Bitte den Code vollständig eingeben.'], 400);
}

$ip = hash('sha256', 'ip|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
$res = with_db(function (array &$db) use ($code, $device, $ip) {
    $now = time();
    // Versuche pro IP und Stunde begrenzen
    foreach ($db['rl'] as $k => $v) if ($now - $v[1] > 3600) unset($db['rl'][$k]);
    $rl = $db['rl'][$ip] ?? [0, $now];
    if ($rl[0] >= MAX_ATTEMPTS_PER_HOUR) return [429, ['ok' => false, 'msg' => 'Zu viele Versuche. Bitte in einer Stunde erneut probieren.']];
    $db['rl'][$ip] = [$rl[0] + 1, $rl[1]];

    $h = code_hash($code);
    if (!isset($db['codes'][$h])) return [404, ['ok' => false, 'msg' => 'Dieser Code ist nicht bekannt. Bitte Schreibweise prüfen.']];
    $c = &$db['codes'][$h];
    if (!empty($c['blocked'])) return [403, ['ok' => false, 'msg' => 'Dieser Code ist gesperrt.']];
    $c['devices'] = $c['devices'] ?? [];
    if (!in_array($device, $c['devices'], true)) {
        if (count($c['devices']) >= MAX_DEVICES) {
            return [409, ['ok' => false, 'msg' => 'Dieser Code ist schon auf ' . MAX_DEVICES . ' Geräten aktiv. Bitte beim Anbieter melden, falls ein Gerät ersetzt werden soll.']];
        }
        $c['devices'][] = $device;
        $c['last'] = date('c', $now);
    }
    unset($db['rl'][$ip]); // erfolgreicher Versuch setzt die Sperre zurück
    return [200, ['ok' => true, 'plan' => $c['plan'] ?? 'voll']];
});
json_out($res[1], $res[0]);
