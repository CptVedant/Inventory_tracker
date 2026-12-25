<?php
function validProduct(array $fields): bool
{
    $name = $fields['product_name'] ?? null;
    $quantity = $fields['quantity'] ?? null;
    $price = $fields['price'] ?? null;

    return is_string($name) && trim($name) !== ''
        && is_string($quantity) && ctype_digit($quantity) && $quantity <= 2147483647
        && is_string($price) && preg_match('/^[0-9]{1,8}(?:\.[0-9]{1,2})?$/D', $price);
}
