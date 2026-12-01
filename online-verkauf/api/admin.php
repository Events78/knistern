<?php
// Verwaltung der Freischaltcodes. Aufruf im Browser: https://eure-domain.de/api/admin.php
require __DIR__ . '/lib.php';
session_start([ 'cookie_httponly' => true, 'cookie_samesite' => 'Strict', 'cookie_secure' => !empty($_SERVER['HTTPS']) ]);
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$err = '';
$weak = ADMIN_PASSWORD === 'BITTE-AENDERN-langes-geheimes-Passwort' || strlen(ADMIN_PASSWORD) < 16;

if (isset($_POST['login']) && !$weak) {
    usleep(400000);
    if (hash_equals(ADMIN_PASSWORD, (string)($_POST['pw'] ?? ''))) {
        session_regenerate_id(true);
        $_SESSION['ok'] = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    } else $err = 'Falsches Passwort.';
}
if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }
$in = !empty($_SESSION['ok']);
$new = [];
$msg = '';

if ($in && $_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['login'])) {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) { http_response_code(400); exit('Ungültige Anfrage.'); }
    $act = $_POST['act'] ?? '';
    if ($act === 'create') {
        $n = max(1, min(200, (int)($_POST['n'] ?? 1)));
        $note = mb_substr(trim((string)($_POST['note'] ?? '')), 0, 80);
        $new = with_db(function (array &$db) use ($n, $note) {
            $out = [];
            while (count($out) < $n) {
                $c = new_code(); $h = code_hash($c);
                if (isset($db['codes'][$h])) continue;
                $db['codes'][$h] = ['note' => $note, 'plan' => 'voll', 'created' => date('c'), 'devices' => []];
                $out[] = $c;
            }
            return $out;
        });
        $msg = count($new) . ' Codes erstellt. Bitte jetzt kopieren, sie werden nur einmal angezeigt.';
    } elseif (in_array($act, ['reset', 'block', 'unblock'], true)) {
        $id = preg_replace('/[^a-f0-9]/', '', (string)($_POST['id'] ?? ''));
        with_db(function (array &$db) use ($id, $act) {
            foreach ($db['codes'] as $h => &$c) if (str_starts_with($h, $id) && strlen($id) >= 10) {
                if ($act === 'reset') $c['devices'] = [];
                if ($act === 'block') $c['blocked'] = true;
                if ($act === 'unblock') unset($c['blocked']);
            }
        });
        $msg = 'Gespeichert.';
    }
}
$db = $in ? with_db(fn(array &$db) => $db) : null;
?><!DOCTYPE html>
<html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Knistern Verwaltung</title>
<style>
body{margin:0;font:16px/1.5 system-ui,sans-serif;background:#13070d;color:#fbeef2}
.w{max-width:900px;margin:0 auto;padding:24px 16px}
h1{font-size:28px;margin:0 0 16px}h2{font-size:20px;margin:28px 0 10px}
.p{background:#22101a;border:1px solid #3d2030;border-radius:16px;padding:16px}
input,button{font:inherit;font-size:16px;min-height:44px;border-radius:12px;border:1px solid #3d2030;background:#170a11;color:#fbeef2;padding:8px 12px}
button{background:#d9466f;border:0;color:#fff;font-weight:700;cursor:pointer}
button.s{background:#2c1522;border:1px solid #3d2030;min-height:36px;padding:4px 10px;font-size:14px}
table{width:100%;border-collapse:collapse;font-size:14px}td,th{text-align:left;padding:8px 6px;border-bottom:1px solid #3d2030;vertical-align:top}
.ok{color:#9fd8cf}.er{color:#ffb0b0}textarea{width:100%;min-height:140px;font:15px monospace;background:#170a11;color:#fbeef2;border:1px solid #3d2030;border-radius:12px;padding:10px}
.row{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
@media(max-width:640px){td:nth-child(3),th:nth-child(3){display:none}}
</style></head><body><div class="w">
<h1>Knistern Verwaltung</h1>
<?php if ($weak): ?>
  <p class="p er">Bitte zuerst in api/config.php ein eigenes Passwort mit mindestens 16 Zeichen eintragen. Erst dann lässt sich die Verwaltung öffnen.</p>
<?php elseif (!$in): ?>
  <form method="post" class="p row"><input type="password" name="pw" placeholder="Passwort" autofocus required><button name="login" value="1">Anmelden</button></form>
  <?php if ($err) echo '<p class="er">' . e($err) . '</p>'; ?>
<?php else: ?>
  <p class="row"><a href="?logout=1" style="color:#f6b6c6">Abmelden</a></p>
  <?php if ($msg) echo '<p class="ok">' . e($msg) . '</p>'; ?>
<?php $base = (!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'eure-domain.de') . rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/') . '/install.html#code='; ?>
  <?php if ($new): ?><div class="p"><b>Neue Codes</b><textarea readonly onclick="this.select()"><?= e(implode("\n", $new)) ?></textarea>
    <p style="margin:14px 0 4px"><b>Fertige Installationslinks</b> <span style="font-size:14px;color:#c9a3b1">(an den Käufer schicken: Link öffnen, App installieren, Code steht schon bereit)</span></p>
    <textarea readonly onclick="this.select()"><?= e(implode("\n", array_map(fn($c) => $base . $c, $new))) ?></textarea></div><?php endif; ?>
  <h2>Codes erstellen</h2>
  <form method="post" class="p row"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="act" value="create">
    <input type="number" name="n" value="1" min="1" max="200" style="width:90px" aria-label="Anzahl">
    <input name="note" placeholder="Notiz, z. B. Name oder Bestellnummer" style="flex:1;min-width:200px">
    <button>Erstellen</button></form>
  <h2>Alle Codes (<?= count($db['codes']) ?>)</h2>
  <div class="p"><table><tr><th>Notiz</th><th>Geräte</th><th>Erstellt</th><th>Kennung</th><th></th></tr>
  <?php foreach (array_reverse($db['codes'], true) as $h => $c): $id = substr($h, 0, 12); ?>
    <tr><td><?= e($c['note'] ?: '–') ?><?= !empty($c['blocked']) ? ' <span class="er">(gesperrt)</span>' : '' ?></td>
      <td><?= count($c['devices'] ?? []) ?> / <?= MAX_DEVICES ?></td><td><?= e(substr($c['created'], 0, 10)) ?></td><td><code><?= e($id) ?></code></td>
      <td><form method="post" class="row"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= e($id) ?>">
        <button class="s" name="act" value="reset">Geräte zurücksetzen</button>
        <?php if (empty($c['blocked'])): ?><button class="s" name="act" value="block">Sperren</button><?php else: ?><button class="s" name="act" value="unblock">Entsperren</button><?php endif; ?>
      </form></td></tr>
  <?php endforeach; ?></table>
  <p style="font-size:14px;color:#c9a3b1">Codes werden nur verschlüsselt gespeichert. Ein verlorener Code lässt sich nicht wieder anzeigen, dann einfach einen neuen erstellen und den alten sperren.</p></div>
<?php endif; ?>
</div></body></html>
