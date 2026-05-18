<?php

require_once 'helpers/response.php';

// Request Method
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Request URI
$requestUri = trim($_SERVER['REQUEST_URI'], '/');

// Convert URI into array
$requestUri = explode('/', $requestUri);

/*
|--------------------------------------------------------------------------
| Route Validation
|--------------------------------------------------------------------------
*/

if (!isset($requestUri[1])) {

    sendResponse(
        404,
        false,
        'Invalid route'
    );
}

$route = $requestUri[1];

/*
|--------------------------------------------------------------------------
| Product Routes
|--------------------------------------------------------------------------
*/

switch ($route) {

    case 'products':

        /*
        |--------------------------------------------------------------------------
        | Create Product
        | POST /products
        |--------------------------------------------------------------------------
        */

        if (
            $requestMethod === 'POST' &&
            count($requestUri) === 2
        ) {

            require 'api/create-product.php';
            exit();
        }

        /*
        |--------------------------------------------------------------------------
        | Get Product
        | GET /products/{id}
        |--------------------------------------------------------------------------
        */

        if (
            $requestMethod === 'GET' &&
            count($requestUri) === 3
        ) {

            require 'api/get-product.php';
            exit();
        }

        /*
        |--------------------------------------------------------------------------
        | Update Product
        | PUT /products/{id}
        |--------------------------------------------------------------------------
        */

        if (
            $requestMethod === 'PUT' &&
            count($requestUri) === 3
        ) {

            require 'api/update-product.php';
            exit();
        }

        break;
}

/*
|--------------------------------------------------------------------------
| Invalid Endpoint
|--------------------------------------------------------------------------
*/

sendResponse(
    404,
    false,
    'Endpoint not found'
);