<?php
require dirname(__DIR__).'/auth.php';
function encodeRecord($r){return json_encode($r);}
function decodeRecord($r){return json_decode($r,true);}
if (!preg_match('~^/movies(?:/([0-9]+))?$~D',$path,$matches)) reply([],404);
$id = isset($matches[1]) ? (int)$matches[1] : null;
$db->exec('CREATE TABLE IF NOT EXISTS movies(id INTEGER PRIMARY KEY, owner TEXT, body TEXT)');
$stmt=$db->prepare('SELECT id,body FROM movies WHERE owner=? AND (? IS NULL OR id=?) ORDER BY id DESC');
$stmt->execute([$owner,$id,$id]);
$rows=[];
foreach ($stmt as $row) {
    $item = ['id'=>$row['id']] + decodeRecord($row['body']);
    if ($id || stripos(implode(' ',$item),$_GET['q'] ?? '')!==false) $rows[]=$item;
}
if ($id!==null && !$rows) reply([],404);
if ($method==='GET') reply($id===null ? $rows : $rows[0]);
if ($method==='DELETE' && $id) {
    $db->prepare('DELETE FROM movies WHERE id=? AND owner=?')->execute([$id,$owner]);
    reply([]);
}
if (!(($method==='PUT' && $id) || ($method==='POST' && !$id))) reply([],405);
$data=[];
foreach (explode(' ','title director year rating') as $key) {
    if (!isset($input[$key]) || !is_scalar($input[$key]) || trim((string)$input[$key])==='') reply(['missing'=>$key],422);
    $data[$key]=trim((string)$input[$key]);
}
if (!ctype_digit($data['year']) || !is_numeric($data['rating']) || $data['rating']<0 || $data['rating']>10) reply([],422);
if ($id) {
    $db->prepare('UPDATE movies SET body=? WHERE id=? AND owner=?')->execute([encodeRecord($data),$id,$owner]);
    reply(['id'=>$id]);
}
$db->prepare('INSERT INTO movies(owner,body) VALUES(?,?)')->execute([$owner,encodeRecord($data)]);
reply(['id'=>(int)$db->lastInsertId()],201);
