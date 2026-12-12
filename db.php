<?php
// Shared database connection for the deploy test.
//
// The connection details are NOT in this repository. They live in a file called
// anywhere-db-config.php in the website's home folder, outside the folder that
// deploys replace, so deploys never overwrite it and the password never goes to GitHub.

const DB_CONFIG_NAME = 'anywhere-db-config.php';

/** Returns [config array or null, list of paths searched]. */
function find_db_config(): array
{
    $searched = [];

    // Optional override: full path to the config file in an environment variable.
    $env = getenv('ANYWHERE_DB_CONFIG');
    if ($env) {
        $searched[] = $env;
        if (@is_file($env)) {
            return [require $env, $searched];
        }
    }

    // Otherwise look in the folders above this one (never in the web folder itself).
    // On Enhance this covers both a plain public_html site (/var/www/<site>/public_html)
    // and a Git deploy (/var/www/<site>/deploys/<commit>).
    $dir = __DIR__;
    for ($i = 0; $i < 4; $i++) {
        $parent = dirname($dir);
        if ($parent === $dir) {
            break;
        }
        $dir = $parent;
        $path = $dir . '/' . DB_CONFIG_NAME;
        $searched[] = $path;
        if (@is_file($path)) {
            return [require $path, $searched];
        }
    }

    return [null, $searched];
}

function db_connect(array $config): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'] ?? 'localhost',
        $config['port'] ?? 3306,
        $config['name']
    );
    return new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 5,
    ]);
}
