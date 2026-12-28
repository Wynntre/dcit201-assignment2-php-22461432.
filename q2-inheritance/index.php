<?php
// Name: Edem Wynn Ankora | Student ID: 22461432 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-28';
echo "\nChecking expiry on $today:\n";
foreach (['Rice' => $rice, 'Milk' => $milk] as $label => $food) {
    echo "$label: " . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

echo "\nAfter a 10% discount:\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
echo "SKU: {$phone->getSku()}, price: {$phone->getPrice()}\n";

echo "\nSmartPhone instanceof Product: " . ($phone instanceof Product ? 'true' : 'false') . "\n";
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent\n";
echo "Parent of $parent: " . get_parent_class($parent) . "\n\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Bad discount: {$e->getMessage()}\n";
}

try {
    new FoodItem('Bread', 15, 'FD-003', '30/12/2026');
} catch (InvalidArgumentException $e) {
    echo "Bad date: {$e->getMessage()}\n";
}