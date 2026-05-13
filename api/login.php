<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

$data = read_json_body();
$email = trim((string)($data['email'] ?? ''));
$password = (string)($data['password'] ?? '');

if ($email === '' || $password === '') {
    json_response([
        'success' => false,
        'message' => 'Email and password are required.'
    ], 422);
}

$stmt = $pdo->prepare('SELECT UserID, Email, Password FROM Users WHERE Email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['Password'])) {
    json_response([
        'success' => false,
        'message' => 'Wrong password or email.'
    ], 401);
}

json_response([
    'success' => true,
    'user' => [
        'UserID' => (int)$user['UserID'],
        'Email' => $user['Email'],
    ],
]);
