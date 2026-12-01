<?php
require __DIR__ . '/config.php';

const CODE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

function normalize_code(string $code): string {
    $c = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code));
    if (str_starts_with($c, 'KN')) $c = substr($c, 2);
    return $c;
}

function code_hash(string $code): string {
    return hash('sha256', 'knistern|' . normalize_code($code));
}

function new_code(): string {
    $out = '';
    for ($i = 0; $i < 12; $i++) $out .= CODE_ALPHABET[random_int(0, strlen(CODE_ALPHABET) - 1)];
    return 'KN-' . substr($out, 0, 4) . '-' . substr($out, 4, 4) . '-' . substr($out, 8, 4);
}

/** Liest die Datenbank, lässt $fn sie ändern und speichert sie unter Dateisperre. */
function with_db(callable $fn) {
    $dir = dirname(DATA_FILE);
    if (!is_dir($dir)) mkdir($dir, 0750, true);
    $fh = fopen(DATA_FILE, 'c+');
    if (!$fh) throw new RuntimeException('Datenablage nicht beschreibbar');
    flock($fh, LOCK_EX);
    $raw = stream_get_contents($fh);
    $raw = preg_replace('/^<\?php exit; \?>\n/', '', (string)$raw); // Schutzzeile entfernen
    $db = $raw ? json_decode($raw, true) : null;
    if (!is_array($db)) $db = ['codes' => [], 'rl' => []];
    $db += ['codes' => [], 'rl' => []];
    $result = $fn($db);
    ftruncate($fh, 0);
    rewind($fh);
    // Die Schutzzeile sorgt dafür, dass die Datei auch ohne .htaccess nie im Browser lesbar ist
    fwrite($fh, "<?php exit; ?>\n" . json_encode($db, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    return $result;
}

function json_out(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
