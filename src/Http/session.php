<?php
declare(strict_types=1);
header('Content-Type: application/json');
function reply(mixed $body, int $code = 200): never {
    http_response_code($code);
    echo json_encode($body);
    exit;
}
$db = new PDO('sqlite:' . dirname(__DIR__,2) . '/data.db');
$db->exec('CREATE TABLE IF NOT EXISTS users(email TEXT PRIMARY KEY, hash TEXT, token TEXT, expires INTEGER)');
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?: [];
if ($method === 'POST' && in_array($path, ['/register','/login'], true)) {
    $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $input['password'] ?? '';
    if (!$email || !is_string($password) || strlen($password) < 10 || strlen($password)>72) reply(['error'=>'Invalid credentials'],400);
    if ($path === '/register') {
        $stmt = $db->prepare('INSERT OR IGNORE INTO users(email,hash) VALUES(?,?)');
        $stmt->execute([$email,password_hash($password,PASSWORD_DEFAULT)]);
        reply([], $stmt->rowCount() ? 201 : 409);
    }
    $query = $db->prepare('SELECT hash FROM users WHERE email=?');
    $query->execute([$email]);
    if (!password_verify($password, $query->fetchColumn() ?: '')) reply([],401);
    $token = bin2hex(random_bytes(32));
    $db->prepare('UPDATE users SET token=?,expires=? WHERE email=?')->execute([hash('sha256',$token),time()+3600,$email]);
    reply(['token'=>$token]);
}
$header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if (!str_starts_with($header,'Bearer ')) reply([],401);
$stmt = $db->prepare('SELECT email FROM users WHERE token=? AND expires>?');
$stmt->execute([hash('sha256',substr($header,7)),time()]);
$owner = $stmt->fetchColumn();
if (!$owner) reply([],401);
