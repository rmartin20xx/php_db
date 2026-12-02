<?php
require __DIR__.'/bootstrap.php';
header('Content-Type: application/json');
function fail(int $status, string $message) {
    http_response_code($status);echo json_encode(['error'=>$message]);exit;
}
if (!signed_in()) fail(401,'Sign in again.');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405,'POST required.');
$data=json_decode(file_get_contents('php://input'),true);
$action=$data['action'] ?? '';
try {
    if ($action==='list') {
        $rows=db()->query('SELECT id, First_name, Middle_name, Surname, Gender, Birthday, Enrolled_date FROM student_records ORDER BY id DESC')->fetchAll();
        echo json_encode(['rows'=>$rows,'role'=>$_SESSION['access'],'user'=>$_SESSION['UserLogin'],'token'=>$_SESSION['token']]);exit;
    }
    if (!hash_equals($_SESSION['token'],$_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) fail(403,'Refresh the directory.');
    if ($action==='logout') {$_SESSION=[];session_destroy();echo '{}';exit;}
    if (!in_array($action,['add','edit','delete'],true)) fail(400,'Unknown action.');
    if ($action!=='add' && $_SESSION['access']!=='administrator') fail(403,'Administrator access required.');
    $id=filter_var($data['id'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    if ($action!=='add' && !$id) fail(400,'Invalid student ID.');
    if ($action==='delete') {
        $q=db()->prepare('DELETE FROM student_records WHERE id=?');$q->execute([$id]);
        if (!$q->rowCount()) fail(404,'Record already removed.');
    } else {
        $values=[];
        foreach (['First_name'=>50,'Middle_name'=>250,'Surname'=>50,'Gender'=>20,'Birthday'=>10,'Enrolled_date'=>10] as $field=>$limit) {
            $value=$data[$field] ?? '';
            if (!is_string($value)) fail(422,'Invalid field.');
            $value=trim($value);
            if (($value==='' && $field!=='Middle_name') || !preg_match('/^.{0,'.$limit.'}$/usD',$value)) fail(422,'Check '.$field.'.');
            $values[]=$value;
        }
        foreach (array_slice($values,4) as $value) {
            $date=DateTimeImmutable::createFromFormat('!Y-m-d',$value);
            if (!$date || $date->format('Y-m-d')!==$value) fail(422,'Invalid date.');
        }
        if ($values[4]>$values[5]) fail(422,'Enrollment precedes birthday.');
        if ($action==='add') {
            $q=db()->prepare('INSERT INTO student_records (First_name,Middle_name,Surname,Gender,Birthday,Enrolled_date) VALUES (?,?,?,?,?,?)');
        } else {
            $q=db()->prepare('UPDATE student_records SET First_name=?,Middle_name=?,Surname=?,Gender=?,Birthday=?,Enrolled_date=?,date_modified=CURRENT_TIMESTAMP WHERE id=?');
            $values[]=$id;
        }
        $q->execute($values);
        if ($action==='edit' && !$q->rowCount()) {
            $check=db()->prepare('SELECT id FROM student_records WHERE id=?');$check->execute([$id]);
            if (!$check->fetch()) fail(404,'Record already removed.');
        }
    }
    echo '{}';
} catch (Throwable $e) {fail(500,'Database request failed.');}
