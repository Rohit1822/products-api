<?php

/*
|--------------------------------------------------------------------------
| Common Headers
|--------------------------------------------------------------------------
*/

header('Content-Type: application/json');

header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');

header('Access-Control-Allow-Headers: Content-Type');

/*
|--------------------------------------------------------------------------
| Handle OPTIONS Request
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {

    http_response_code(200);
    exit();
}

/*
|--------------------------------------------------------------------------
| Common JSON Response Function
|--------------------------------------------------------------------------
*/

function sendResponse(
    $statusCode,
    $success,
    $message,
    $data = null
) {

    http_response_code($statusCode);

    $response = [
        'success' => $success,
        'message' => $message
    ];

    if ($data !== null) {

        $response['data'] = $data;
    }

    echo json_encode(
        $response,
        JSON_PRETTY_PRINT
    );

    exit();
}