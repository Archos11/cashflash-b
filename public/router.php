<?php
declare(strict_types=1);

/**
 * Nanganin rewrite Apache kalau lagi jalanin pake PHP built-in server.
 * Biar URL kayak /app.php tetep jalan walaupun tanpa .htaccess.
 */
$path = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';

if ($path === '/.well-known/oauth-authorization-server'
    || preg_match('~^/\.well-known/oauth-protected-resource(?:/.*)?$~', $path) === 1) {
    require __DIR__ . '/oauth/metadata.php';
    return true;
}

if (preg_match('~^/oauth/(authorize|token|register|revoke|metadata)$~', $path, $matches) === 1) {
    require __DIR__ . '/oauth/' . $matches[1] . '.php';
    return true;
}

if ($path === '/mcp') {
    require __DIR__ . '/mcp.php';
    return true;
}

if ($path === '/mcp-tokens') {
    require __DIR__ . '/mcp-tokens.php';
    return true;
}

return false;
