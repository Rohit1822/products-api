<?php

function findProductById(
    $products,
    $productId
) {

    foreach ($products as $index => $product) {

        if ($product['id'] == $productId) {

            return [
                'index' => $index,
                'product' => $product
            ];
        }
    }

    return null;
}