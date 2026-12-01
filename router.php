<?php
/** Router de desenvolvimento: php -S localhost:8000 router.php */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = is_string($path) ? rawurldecode($path) : '/';
if (str_contains($path, "\0") || str_contains($path, '\\') || preg_match('~(?:^|/)\.\.(?:/|$)~', $path)) {
    require __DIR__ . '/403.php';
    return true;
}
$private = preg_match('~^/(?:config|database|includes|tools)(?:/|$)~i', $path)
    || preg_match('~(?:^|/)(?:\.git|\.env|README\.md|router\.php)~i', $path)
    || preg_match('~\.(?:sqlite|sqlite3|db|log|bak|sql|ini|json|lock)$~i', $path);
if ($private) {
    require __DIR__ . '/403.php';
    return true;
}
$target = realpath(__DIR__ . $path);
if ($path === '/') $target = __DIR__ . '/index.php';
$root = rtrim(str_replace('\\', '/', realpath(__DIR__) ?: __DIR__), '/');
$normalized = $target ? str_replace('\\', '/', $target) : '';
if (DIRECTORY_SEPARATOR === '\\') {
    $root = strtolower($root);
    $normalized = strtolower($normalized);
}
if ($target && str_starts_with($normalized, $root . '/') && is_file($target)) {
    return false;
}
require __DIR__ . '/404.php';
return true;
