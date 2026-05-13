<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

json_response([
    'success' => true,
    'message' => 'Database connection is working.'
]);
