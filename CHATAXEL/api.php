<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Access-Control-Allow-Origin: *');

$dataDir = __DIR__ . '/data';
$msgFile = $dataDir . '/messages.json';

if (!is_dir($dataDir)) @mkdir($dataDir, 0755, true);
if (!file_exists($msgFile)) file_put_contents($msgFile, '[]');

$action = $_GET['action'] ?? '';

/* ---- GET messages ---- */
if ($action === 'get') {
    $after = max(0, (int)($_GET['after'] ?? 0));
    $msgs  = json_decode(file_get_contents($msgFile), true) ?: [];
    $new   = array_values(array_filter($msgs, function($m) use ($after) { return $m['id'] > $after; }));

    // Active users in the last 10 minutes
    $t10     = time() - 600;
    $recents = array_unique(array_column(
        array_filter($msgs, function($m) use ($t10) { return $m['ts'] >= $t10; }),
        'nombre'
    ));

    echo json_encode([
        'ok'       => true,
        'messages' => $new,
        'total'    => count($msgs),
        'active'   => count($recents),
    ]);
    exit;
}

/* ---- SEND message ---- */
if ($action === 'send' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim(mb_substr($_POST['nombre'] ?? '', 0, 30));
    $texto  = trim(mb_substr($_POST['texto']  ?? '', 0, 1000));

    if (!$nombre || !$texto) {
        echo json_encode(['ok' => false, 'error' => 'Datos incompletos']);
        exit;
    }

    // Exclusive lock to avoid race conditions
    $fp = fopen($msgFile, 'c+');
    flock($fp, LOCK_EX);
    rewind($fp);
    $raw  = stream_get_contents($fp);
    $msgs = json_decode($raw, true) ?: [];
    $id   = empty($msgs) ? 1 : max(array_column($msgs, 'id')) + 1;

    $msg = [
        'id'     => $id,
        'nombre' => $nombre,
        'texto'  => $texto,
        'hora'   => date('H:i'),
        'fecha'  => date('d/m/Y'),
        'ts'     => time(),
    ];

    $msgs[] = $msg;
    if (count($msgs) > 500) $msgs = array_slice($msgs, -500);

    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($msgs, JSON_UNESCAPED_UNICODE));
    flock($fp, LOCK_UN);
    fclose($fp);

    echo json_encode(['ok' => true, 'message' => $msg]);
    exit;
}

/* ---- CLEAR chat (all users can clear) ---- */
if ($action === 'clear' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    file_put_contents($msgFile, '[]');
    echo json_encode(['ok' => true]);
    exit;
}

echo json_encode(['ok' => false, 'error' => 'Acción no válida']);
