<?php
require __DIR__.'/bootstrap.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {http_response_code(403);exit('Refresh the sign-in page.');}
    try {
        $q=db()->prepare('SELECT id, username, password, access FROM user_accounts WHERE username=? LIMIT 1');
        $q->execute([trim($_POST['username'] ?? '')]); $account=$q->fetch();
        $pass=$_POST['password'] ?? '';
        if ($account && $pass!=='' && password_verify($pass,$account['password']) && in_array($account['access'],['administrator','user'],true)) {
            session_regenerate_id(true);
            $_SESSION=['UserLogin'=>$account['username'],'access'=>$account['access'],'token'=>bin2hex(random_bytes(32))];
            header('Location: index.php');exit;
        }
        $error='Check your username and password.';
    } catch (Throwable $e) {$error='Database unavailable. Check the server configuration.';}
}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registrar sign in</title><link rel="stylesheet" href="records.css"><main><small>REGISTRAR</small><h1>Staff sign in</h1><p role="alert"><?=htmlspecialchars($error)?></p><form method="post"><fieldset><input type="hidden" name="token" value="<?=$_SESSION['token']?>"><label>Username<input name="username" autocomplete="username" required></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button>Sign in</button></fieldset></form></main></html>
