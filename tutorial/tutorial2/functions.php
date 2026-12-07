<?php

function formatPrice($price) {
    return "Rs. " . number_format($price);
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, function($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });
}