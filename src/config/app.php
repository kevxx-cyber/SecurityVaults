<?php
declare(strict_types=1);

// Carga un .env privado situado en la raíz del proyecto. Nunca debe estar dentro de public/.
$projectRoot = dirname(__DIR__, 2);
$envPath = $projectRoot . DIRECTORY_SEPARATOR . '.env';
if (is_file($envPath) && is_readable($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim(trim($value), "\"'");
        if ($name !== '' && getenv($name) === false) {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
        }
    }
}

$appEnv = getenv('APP_ENV') ?: 'development';
$demoValue = getenv('APP_DEMO_MODE');
$appDemoMode = $demoValue === false ? ($appEnv !== 'production') : filter_var($demoValue, FILTER_VALIDATE_BOOLEAN);

if (!defined('SV_ROOT')) {
    define('SV_ROOT', $projectRoot);
    define('SV_APP_NAME', getenv('APP_NAME') ?: 'SecurityVaults');
    define('SV_APP_ENV', $appEnv);
    define('SV_APP_DEBUG', filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN));
    define('SV_DEMO_MODE', $appDemoMode);
    define('SV_DB_HOST', getenv('DB_HOST') ?: 'localhost');
    define('SV_DB_PORT', (int) (getenv('DB_PORT') ?: 3306));
    define('SV_DB_NAME', getenv('DB_DATABASE') ?: 'proyecto');
    define('SV_DB_USER', getenv('DB_USERNAME') ?: '');
    define('SV_DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
}
