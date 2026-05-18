<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/validator.php';
require_once __DIR__ . '/../helpers/response.php';

/*
|--------------------------------------------------------------------------
| Get JSON Input
|--------------------------------------------------------------------------
*/

$input = json_decode(
    file_get_contents('php://input'),
    true
);

/*
|--------------------------------------------------------------------------
| Invalid JSON Validation
|--------------------------------------------------------------------------
*/

if (!$input) {

    sendResponse(
        400,
        false,
        'Invalid JSON request'
    );
}

/*
|--------------------------------------------------------------------------
| Validate Product Data
|--------------------------------------------------------------------------
*/

$errors = validateProduct($input);

if (!empty($errors)) {

    sendResponse(
        422,
        false,
        'Validation failed',
        $errors
    );
}

/*
|--------------------------------------------------------------------------
| Read Existing Products
|--------------------------------------------------------------------------
*/

$database = new Database();

$products = $database->read();

/*
|--------------------------------------------------------------------------
| Generate Product ID
|--------------------------------------------------------------------------
*/

$newId = count($products) > 0
    ? end($products)['id'] + 1
    : 1;

/*
|--------------------------------------------------------------------------
| Create Product Array
|--------------------------------------------------------------------------
*/

$newProduct = [

    'id' => $newId,

    'name' => htmlspecialchars(
        trim($input['name'])
    ),

    'description' => isset($input['description'])
        ? htmlspecialchars(trim($input['description']))
        : '',

    'price' => (float) $input['price'],

    'quantity' => (int) $input['quantity'],

    'created_at' => date('Y-m-d H:i:s')
];

/*
|--------------------------------------------------------------------------
| Save Product
|--------------------------------------------------------------------------
*/

$products[] = $newProduct;

$database->write($products);

/*
|--------------------------------------------------------------------------
| Success Response
|--------------------------------------------------------------------------
*/

sendResponse(
    201,
    true,
    'Product created successfully',
    $newProduct
);