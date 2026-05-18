<?php

function validateProduct(
    $input,
    $isUpdate = false
) {

    $errors = [];

    /*
    |--------------------------------------------------------------------------
    | Name Validation
    |--------------------------------------------------------------------------
    */

    if (!$isUpdate || isset($input['name'])) {

        if (empty($input['name'])) {

            $errors['name'] = 'Product name is required';
        }
        elseif (!is_string($input['name'])) {

            $errors['name'] = 'Name must be string';
        }
        elseif (strlen($input['name']) > 255) {

            $errors['name'] = 'Name maximum length is 255';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Description Validation
    |--------------------------------------------------------------------------
    */

    if (
        isset($input['description']) &&
        !is_string($input['description'])
    ) {

        $errors['description'] = 'Description must be string';
    }

    /*
    |--------------------------------------------------------------------------
    | Price Validation
    |--------------------------------------------------------------------------
    */

    if (!$isUpdate || isset($input['price'])) {

        if (!isset($input['price'])) {

            $errors['price'] = 'Price is required';
        }
        elseif (!is_numeric($input['price'])) {

            $errors['price'] = 'Price must be numeric';
        }
        elseif ($input['price'] <= 0) {

            $errors['price'] = 'Price must be greater than 0';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Quantity Validation
    |--------------------------------------------------------------------------
    */

    if (!$isUpdate || isset($input['quantity'])) {

        if (!isset($input['quantity'])) {

            $errors['quantity'] = 'Quantity is required';
        }
        elseif (!is_int($input['quantity'])) {

            $errors['quantity'] = 'Quantity must be integer';
        }
        elseif ($input['quantity'] < 0) {

            $errors['quantity'] = 'Quantity cannot be negative';
        }
    }

    return $errors;
}