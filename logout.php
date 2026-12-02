<?php
require __DIR__.'/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && hash_equals($_SESSION['token'],(string)($_POST['token'] ?? ''))) {
    $_SESSION=[];session_destroy();header('Location: login.php');exit;
}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign out</title><link rel="stylesheet" href="records.css"><main><form method="post"><input type="hidden" name="token" value="<?=$_SESSION['token']?>"><button>Confirm sign out</button></form></main></html>
