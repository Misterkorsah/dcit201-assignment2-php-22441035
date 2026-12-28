<?php
declare(strict_types=1);

// Name: Emmanuel Arku Korsah
// Student ID: 22441035
// Question 2: Inheritance

require_once 'Product.php';

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-01-10");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-12-31");

$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

$phone = new SmartPhone("Samsung Galaxy", 3500.00, "PH-001", 12, 256);

echo "CAMPUS SHOP PRODUCTS\n\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nEXPIRY CHECKS\n";
var_dump($food1->isExpired("2026-12-28"));
var_dump($food2->isExpired("2026-12-28"));

echo "\nPHONE DISCOUNT\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

echo "\nINHERITANCE CHECKS\n";
var_dump($phone instanceof Product);
echo "Parent class: " . get_parent_class($phone) . "\n";
var_dump($phone instanceof ElectronicItem);