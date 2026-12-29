<?php
declare(strict_types=1);

// Name: Wumbei Ayman Saani Wumbei
// Student ID: 22467023
// Question 2: Inheritance

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

// Creating two food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2025-12-01");
$food2 = new FoodItem("Milo 500g", 85, "FD-002", "2027-12-01");

// Creating an electronic item
$laptop = new ElectronicItem("HP Laptop", 4500, "EL-001", 24);

// Creating a smartphone
$phone = new SmartPhone("Samsung Galaxy", 3200, "SP-001", 12, 256);

// Displaying product summaries
echo "CAMPUS SHOP PRODUCTS\n\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Checking food expiry dates
echo "\nEXPIRY CHECKS\n";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired("2026-12-28"));

echo "Milo expired: ";
var_dump($food2->isExpired("2026-12-28"));

// Applying discount to smartphone
echo "\nSMARTPHONE DISCOUNT\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

// Testing inheritance
echo "\nINHERITANCE CHECKS\n";

var_dump($phone instanceof Product);

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";