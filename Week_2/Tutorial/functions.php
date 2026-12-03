<?php

// Exercise 12
function formatPrice($price)
{
    return "Rs. " . number_format($price, 0);
}

// Exercise 13
function getProductsUnderPrice(array $products, $maxPrice)
{
    return array_filter($products, function ($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });
}
