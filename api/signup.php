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

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response([
        'success' => false,
        'message' => 'Please enter a valid email address.'
    ], 422);
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare('INSERT INTO Users (Email, Password) VALUES (:email, :password)');
    $stmt->execute([
        ':email' => $email,
        ':password' => $passwordHash,
    ]);

    json_response([
        'success' => true,
        'user' => [
            'UserID' => (int)$pdo->lastInsertId(),
            'Email' => $email,
        ],
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        json_response([
            'success' => false,
            'message' => 'This email is already registered.'
        ], 409);
    }

    json_response([
        'success' => false,
        'message' => 'Unable to create account.'
    ], 500);
}
