<?php

namespace App\Exceptions;

use Exception;

class ProductException extends Exception
{
    public static function invalidPrice(): self
    {
        return new self('Price must be greater than 0');
    }

    public static function invalidStock(): self
    {
        return new self('Stock cannot be negative');
    }

    public static function notFound(): self
    {
        return new self('Product not found');
    }
}
