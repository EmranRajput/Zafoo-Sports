<?php

// Local PHP server only. Let Laravel handle pages and the built-in server
// handle videos, byte ranges, uploads and all non-versioned files normally.
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$canCompress = function_exists('ob_gzhandler') && ! ini_get('zlib.output_compression');
if (in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)
    && preg_match('~^/build/assets/[A-Za-z0-9_.-]+-[A-Za-z0-9_-]{8}\.(css|js|woff2?|webp|svg)$~D', $uri, $match)
    && is_file($file = __DIR__.'/public'.$uri)) {
    $type = match ($match[1]) {
        'css' => 'text/css',
        'js' => 'text/javascript',
        'woff', 'woff2' => 'font/'.$match[1],
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
    };
    header('Content-Type: '.$type);
    header('Cache-Control: public, max-age=31536000, immutable');

    if ($canCompress && in_array($match[1], ['css', 'js', 'svg'], true)) {
        ob_start('ob_gzhandler');
    }
    readfile($file);

    return true;
}

if ($canCompress && $_SERVER['REQUEST_METHOD'] === 'GET'
    && preg_match('~^/(?:custom-services|products(?:/[a-z0-9-]+){0,2})?$~D', $uri)) {
    ob_start('ob_gzhandler');
}

return require __DIR__.'/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';
