<?php
require __DIR__.'/bootstrap.php';
if (!signed_in()) {header('Location: login.php');exit;}
$page = file_get_contents(__DIR__.'/directory.html');
echo str_replace('<body>', '<body data-backend="mysql">', $page);
