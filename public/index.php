<?php
declare(strict_types=1);
$src = dirname(__DIR__) . '/src/';
require $src . 'Http/session.php';
require $src . 'Domain/Movie.php';
require $src . 'Application/Collection.php';
require $src . 'Infrastructure/codec.php';
require $src . 'Infrastructure/SqliteRecords.php';

if (!preg_match('~^/movies(?:/([0-9]+))?$~D', $path, $matches)) reply([],404);
$id = isset($matches[1]) ? (int)$matches[1] : null;
$items = new Collection(new SqliteRecords($db), $owner);
$rows = $items->read($id, (string)($_GET['q'] ?? ''));
if ($id !== null && !$rows) reply([],404);
if ($method === 'GET') reply($id === null ? $rows : $rows[0]);
if ($method === 'DELETE' && $id) {
    $items->delete($id);
    reply([]);
}
if (!(($method === 'PUT' && $id) || ($method === 'POST' && $id === null))) reply([],405);
try {
    reply(['id'=>$items->save($id, $input)], $id === null ? 201 : 200);
} catch (InvalidArgumentException $error) {
    reply(['error'=>$error->getMessage()],422);
}
