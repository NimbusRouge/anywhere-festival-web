<?php
// Small health check: proves PHP runs and shows where the files were deployed.
header('Content-Type: application/json');
header('Cache-Control: no-store');

echo json_encode([
    'php_version'   => PHP_VERSION,
    'server_time'   => date('c'),
    'hostname'      => gethostname(),
    'server'        => $_SERVER['SERVER_SOFTWARE'] ?? 'unknown',
    'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'unknown',
    'script_path'   => __FILE__,
    'files_updated' => date('c', filemtime(__DIR__ . '/version.json')),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
