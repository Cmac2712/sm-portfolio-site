<?php
/**
 * Vercel front controller.
 *
 * Vercel only runs PHP from /api, so every non-static request is rewritten
 * here (see vercel.json) and dispatched to the matching page in the project
 * root, mirroring the old .htaccess rule: /about-me -> about-me.php
 */

$root = dirname(__DIR__);

// Path the visitor actually requested, passed through by the rewrite.
$route = isset($_GET['__route']) ? $_GET['__route'] : parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
unset($_GET['__route']);

$route = trim($route, '/');
$page  = preg_replace('/\.php$/', '', $route === '' ? 'index' : $route);

// Only allow top-level pages (no slashes, so inc/ and api/ can't be reached).
if (!preg_match('/^[A-Za-z0-9_-]+$/', $page) || !is_file("$root/$page.php")) {
    http_response_code(404);
    echo 'Page not found';
    exit;
}

// Restore the server vars the pages rely on (nav.php, pagination.php).
$query = http_build_query($_GET);
$_SERVER['REQUEST_URI'] = '/' . $route . ($query !== '' ? '?' . $query : '');
$_SERVER['QUERY_STRING'] = $query;
$_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'] = "/$page.php";
$_SERVER['SCRIPT_FILENAME'] = "$root/$page.php";

// Pages include './inc/...', relative to the project root.
chdir($root);
require "$root/$page.php";
