<?php

class Database
{
    /*
    |--------------------------------------------------------------------------
    | JSON File Path
    |--------------------------------------------------------------------------
    */

    private $file = __DIR__ . '/../storage/products.json';

    /*
    |--------------------------------------------------------------------------
    | Read Products
    |--------------------------------------------------------------------------
    */

    public function read()
    {
        // Create file if not exists
        if (!file_exists($this->file)) {

            file_put_contents(
                $this->file,
                json_encode([])
            );
        }

        $products = file_get_contents($this->file);

        return json_decode($products, true);
    }

    /*
    |--------------------------------------------------------------------------
    | Write Products
    |--------------------------------------------------------------------------
    */

    public function write($products)
    {
        file_put_contents(
            $this->file,
            json_encode(
                $products,
                JSON_PRETTY_PRINT
            )
        );
    }
}