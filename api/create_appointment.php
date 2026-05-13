<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

$data = read_json_body();

$userId = (int)($data['userId'] ?? 0);
$fullName = trim((string)($data['fullName'] ?? ''));
$contactNo = trim((string)($data['contactNo'] ?? ''));
$address = trim((string)($data['address'] ?? ''));
$purpose = trim((string)($data['purpose'] ?? ''));
$office = trim((string)($data['office'] ?? ''));

if ($userId <= 0 || $fullName === '' || $contactNo === '' || $address === '' || $purpose === '' || $office === '') {
    json_response([
        'success' => false,
        'message' => 'Please complete all required appointment fields.'
    ], 422);
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO Appointments (UserID, FullName, ContactNo, Address, Purpose, Office)
         VALUES (:userId, :fullName, :contactNo, :address, :purpose, :office)'
    );

    $stmt->execute([
        ':userId' => $userId,
        ':fullName' => $fullName,
        ':contactNo' => $contactNo,
        ':address' => $address,
        ':purpose' => $purpose,
        ':office' => $office,
    ]);

    json_response([
        'success' => true,
        'appointmentId' => (int)$pdo->lastInsertId(),
    ]);
} catch (PDOException $e) {
    json_response([
        'success' => false,
        'message' => 'Unable to save appointment request.'
    ], 500);
}
