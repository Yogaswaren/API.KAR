<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 1. Route /api/ to /api/index.php
if (preg_match('#^/api/#', $uri)) {
    include __DIR__ . '/api/index.php';
    exit;
}

// 2. Route /icv/{no_document} to /welcome/check_document.php?no_document={no_document}
if (preg_match('#^/icv/(.+)$#', $uri, $matches)) {
    $_GET['no_document'] = urldecode($matches[1]);
    include __DIR__ . '/welcome/check_document.php';
    exit;
}

// 3. Serve existing files/directories
if (file_exists(__DIR__ . $uri)) {
    if (preg_match('#\.(?:css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$#i', $uri)) {
        header("Cache-Control: public, max-age=31536000, immutable");
    }
    return false;
}

// 4. Default fallback
return false;
?>
