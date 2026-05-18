<?php


require_once __DIR__ . '/../helpers/product-helper.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/validator.php';
require_once __DIR__ . '/../helpers/response.php';

/*
|--------------------------------------------------------------------------
| Get Product ID
|--------------------------------------------------------------------------
*/

$productId = (int) $requestUri[2];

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
| Validate Update Data
|--------------------------------------------------------------------------
*/

$errors = validateProduct(
    $input,
    true
);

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
| Read Products
|--------------------------------------------------------------------------
*/

$database = new Database();

$products = $database->read();

/*
|--------------------------------------------------------------------------
| Find Product
|--------------------------------------------------------------------------
*/

$productData = findProductById(
    $products,
    $productId
);

/*
|--------------------------------------------------------------------------
| Product Not Found
|--------------------------------------------------------------------------
*/

if (!$productData) {

    sendResponse(
        404,
        false,
        'Product not found'
    );
}

$index = $productData['index'];

/*
|--------------------------------------------------------------------------
| Partial Update
|--------------------------------------------------------------------------
*/

if (isset($input['name'])) {

    $products[$index]['name'] = htmlspecialchars(
        trim($input['name'])
    );
}

if (isset($input['description'])) {

    $products[$index]['description'] = htmlspecialchars(
        trim($input['description'])
    );
}

if (isset($input['price'])) {

    $products[$index]['price'] = (float) $input['price'];
}

if (isset($input['quantity'])) {

    $products[$index]['quantity'] = (int) $input['quantity'];
}

/*
|--------------------------------------------------------------------------
| Update Timestamp
|--------------------------------------------------------------------------
*/

$products[$index]['updated_at']
    = date('Y-m-d H:i:s');

/*
|--------------------------------------------------------------------------
| Save Updated Product
|--------------------------------------------------------------------------
*/

$database->write($products);

/*
|--------------------------------------------------------------------------
| Success Response
|--------------------------------------------------------------------------
*/

sendResponse(
    200,
    true,
    'Product updated successfully',
    $products[$index]
);