<?php
// Notes API for the database check.
//   GET  notes.php           -> list the latest notes
//   POST notes.php message=… -> add a note, then list
// Each note records the site version it was written under, so after a new
// deploy you can see that notes from earlier versions are still there.

require __DIR__ . '/db.php';

header('Content-Type: application/json');
header('Cache-Control: no-store');

function respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

[$config, $searched] = find_db_config();
if ($config === null) {
    respond(500, [
        'ok'       => false,
        'error'    => 'Database config file not found. Create ' . DB_CONFIG_NAME . ' in the website\'s home folder (see README).',
        'searched' => $searched,
    ]);
}

try {
    $db = db_connect($config);
    $db->exec(
        'CREATE TABLE IF NOT EXISTS deploy_test_notes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            message VARCHAR(200) NOT NULL,
            site_version VARCHAR(50) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) DEFAULT CHARSET=utf8mb4'
    );

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $message = trim((string)($_POST['message'] ?? ''));
        if ($message === '' || mb_strlen($message) > 200) {
            respond(400, ['ok' => false, 'error' => 'Message must be 1–200 characters.']);
        }
        $version = json_decode((string)@file_get_contents(__DIR__ . '/version.json'), true)['version'] ?? 'unknown';
        $stmt = $db->prepare('INSERT INTO deploy_test_notes (message, site_version) VALUES (?, ?)');
        $stmt->execute([$message, (string)$version]);
    } elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        respond(405, ['ok' => false, 'error' => 'Use GET or POST.']);
    }

    $total = (int)$db->query('SELECT COUNT(*) FROM deploy_test_notes')->fetchColumn();
    $notes = $db->query(
        'SELECT id, message, site_version, created_at FROM deploy_test_notes ORDER BY id DESC LIMIT 20'
    )->fetchAll();

    respond(200, [
        'ok'       => true,
        'database' => $config['name'],
        'total'    => $total,
        'notes'    => $notes,
    ]);
} catch (PDOException $e) {
    respond(500, ['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
