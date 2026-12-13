<?php
/**
 * Render one root page to stdout as it would have been served by Apache.
 * Usage: php scripts/render.php <page>   (e.g. about-me, index)
 */
$root = dirname(__DIR__);
$page = $argv[1];

$_SERVER['REQUEST_URI'] = $page === 'index' ? '/' : "/$page";
$_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'] = "/$page.php";
$_SERVER['SCRIPT_FILENAME'] = "$root/$page.php";

chdir($root); // pages include './inc/...'
require "$root/$page.php";
