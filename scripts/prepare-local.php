<?php

// Prepare a fresh local checkout before Composer loads Laravel.
// Existing configuration, application keys and databases are preserved.
$root = dirname(__DIR__);
$envPath = $root.'/.env';

foreach (['bootstrap/cache', 'storage/app/private', 'storage/app/public', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/framework/testing', 'storage/logs'] as $directory) {
    $path = $root.'/'.$directory;
    if (!is_dir($path) && !mkdir($path, 0775, true) && !is_dir($path)) {
        fwrite(STDERR, "Cannot create directory: {$directory}\n");
        exit(1);
    }
}

if (!is_file($envPath) && !copy($root.'/.env.example', $envPath)) {
    fwrite(STDERR, "Cannot create .env\n");
    exit(1);
}

$env = file_get_contents($envPath);
if ($env === false) {
    fwrite(STDERR, "Cannot read .env\n");
    exit(1);
}
if (preg_match('/^APP_KEY\s*=([^\r\n]*)/m', $env, $match)) {
    $missingKey = trim($match[1], " \t\"'") === '';
} else {
    $missingKey = true;
}
if ($missingKey) {
    $keyLine = 'APP_KEY=base64:'.base64_encode(random_bytes(32));
    $env = isset($match[0])
        ? preg_replace('/^APP_KEY\s*=[^\r\n]*/m', $keyLine, $env, 1)
        : rtrim($env).PHP_EOL.$keyLine.PHP_EOL;
    if (file_put_contents($envPath, $env) === false) {
        fwrite(STDERR, "Cannot write .env\n");
        exit(1);
    }
}

$database = $root.'/database/database.sqlite';
if (!is_file($database) && !touch($database)) {
    fwrite(STDERR, "Cannot create SQLite database\n");
    exit(1);
}

echo "Local folders, .env and SQLite are ready. Existing keys and data were preserved.\n";
