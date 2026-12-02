<?php
if (PHP_SAPI!=='cli') {http_response_code(404);exit;}
require __DIR__.'/bootstrap.php';
[$script,$username,$role]=array_pad($argv,3,'');
if (!$username || !in_array($role,['administrator','user'],true)) exit("Usage: php staff.php USERNAME administrator|user (password via stdin)\n");
$password=rtrim((string)fgets(STDIN),"\r\n");
if (strlen($password)<12) exit("Use at least 12 characters.\n");
$db=db();$db->beginTransaction();
$q=$db->prepare('SELECT id FROM user_accounts WHERE username=? FOR UPDATE');$q->execute([$username]);$ids=$q->fetchAll(PDO::FETCH_COLUMN);
if (count($ids)>1) {$db->rollBack();exit("Duplicate username. Resolve before setting credentials.\n");}
$hash=password_hash($password,PASSWORD_DEFAULT);
if ($ids) {$db->prepare('UPDATE user_accounts SET password=?,access=? WHERE id=?')->execute([$hash,$role,$ids[0]]);}
else {$db->prepare('INSERT INTO user_accounts (password,access,username) VALUES (?,?,?)')->execute([$hash,$role,$username]);}
$db->commit();echo "Staff credentials saved.\n";
