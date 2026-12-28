<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "---CAMPUS SHOP PRODUCTS----\n\n";

// Create two food items
$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-10-15"
);

$milk = new FoodItem(
    "Fresh Milk",
    35.00,
    "FD-002",
    "2027-06-30"
);

// Create an electronic item
$laptop = new ElectronicItem(
    "HP Laptop",
    5000.00,
    "EL-001",
    12
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy A55",
    4500.00,
    "SP-001",
    12,
    128
);

// Display product summaries
echo "----PRODUCT SUMMARIES-----\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\n----EXPIRY CHECK----\n";

$today = "2026-12-28";

echo "Rice expired? ";
var_dump($rice->isExpired($today));

echo "Milk expired? ";
var_dump($milk->isExpired($today));

// Apply a discount to the smartphone
echo "\n----DISCOUNT TEST----\n";

echo "Phone before discount: " . $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "Phone after 10% discount: " . $phone->getSummary() . "\n";

// Test inheritance
echo "\n----INHERITANCE TEST----\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "Direct parent of SmartPhone: ";
echo get_parent_class($phone) . "\n";