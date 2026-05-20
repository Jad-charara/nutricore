<?php
// ==============================
// add_to_cart.php
// ==============================
// This file receives data from product.php (via fetch / POST)
// and stores items in the session cart.
//
// IMPORTANT:
// This version TRUSTS the price sent from the client.
// That is OK for a SCHOOL PROJECT.
// (In real apps, price is recalculated on the server.)

// ------------------------------
// 1) Start the session
// Needed to use $_SESSION
// ------------------------------
session_start();

// ------------------------------
// 2) Initialize cart if it doesn't exist yet
// ------------------------------
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ------------------------------
// 3) Read POST data sent from product.php
// Using null coalescing (??) to avoid undefined index errors
// ------------------------------
$id     = (int)($_POST['id'] ?? 0);      // Product ID
$name   = $_POST['name'] ?? '';          // Product name
$price  = (float)($_POST['price'] ?? 0); // Price PER UNIT (already calculated in JS)
$flavor = $_POST['flavor'] ?? '';        // Selected flavor
$size   = $_POST['size'] ?? '';          // Selected size
$qty    = (int)($_POST['qty'] ?? 1);      // Quantity

// ------------------------------
// 4) Basic validation
// If any important value is invalid, stop execution
// ------------------------------
if ($id <= 0 || $name === '' || $price <= 0 || $qty <= 0) {
    die("Invalid data");
}

// ------------------------------
/*
5) Create a UNIQUE KEY for the cart item

Why?
- Same product
- Different size OR flavor
→ should be treated as different cart items

Example key:
101-Chocolate-2kg
*/
// ------------------------------
$key = $id . '-' . $flavor . '-' . $size;

// ------------------------------
// 6) If item already exists in cart
// → increase quantity
// Otherwise
// → create new cart item
// ------------------------------
if (isset($_SESSION['cart'][$key])) {

    // Item already in cart → add quantity
    $_SESSION['cart'][$key]['qty'] += $qty;

} else {

    // New item → store all info
    $_SESSION['cart'][$key] = [
        'id'     => $id,
        'name'   => $name,
        'price'  => $price,   // unit price
        'flavor' => $flavor,
        'size'   => $size,
        'qty'    => $qty
    ];
}

// ------------------------------
// 7) Send response back to JavaScript
// Your fetch() expects a response
// ------------------------------
echo "OK";

// ------------------------------
// 8) DEBUG OUTPUT (optional)
// This helps you SEE what is being sent and stored
// Remove this in production
// ------------------------------
echo "<pre>";
print_r($_POST);
print_r($_SESSION['cart']);
echo "</pre>";
