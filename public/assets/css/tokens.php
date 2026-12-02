<?php
declare(strict_types=1);

$tokensFile = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'diseño' . DIRECTORY_SEPARATOR . 'tokens.css';
if (!is_file($tokensFile) || !is_readable($tokensFile)) {
    http_response_code(404);
    exit('No se encuentra el archivo de tokens del diseño.');
}
header('Content-Type: text/css; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
readfile($tokensFile);
