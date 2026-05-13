<?php
declare(strict_types=1);

header('Content-Type: application/json');

$host = '127.0.0.1';
$dbname = 'quillotes_booking';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed. Check api/db.php and make sure MySQL is running.'
    ]);
    exit;
}

function read_json_body(): array
{
    $input = file_get_contents('php://input');
    $data = json_decode($input ?: '{}', true);

    return is_array($data) ? $data : [];
}

function json_response(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}
