<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 2: Inheritance

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-12-20');
$kettle = new ElectronicItem('Electric Kettle', 250.00, 'EL-001', 6);
$phone = new SmartPhone('Galaxy A15', 2400.00, 'EL-002', 12, 128);

echo '--- Summaries ---' . PHP_EOL;
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo PHP_EOL . "--- Expiry check (today is $today) ---" . PHP_EOL;
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ' expired? ' . ($food->isExpired($today) ? 'yes' : 'no')
        . ' (expiry ' . $food->getExpiryDate() . ')' . PHP_EOL;
}
echo 'FD-002 expired on its expiry day 2026-12-20? '
    . ($milk->isExpired('2026-12-20') ? 'yes' : 'no') . PHP_EOL;

echo PHP_EOL . '--- Discount on the phone ---' . PHP_EOL;
echo 'Before: ' . $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(15);
echo 'After 15% off: ' . $phone->getSummary() . PHP_EOL;

echo PHP_EOL . '--- Is a SmartPhone a Product? ---' . PHP_EOL;
echo '$phone instanceof SmartPhone: ' . var_export($phone instanceof SmartPhone, true) . PHP_EOL;
echo '$phone instanceof ElectronicItem: ' . var_export($phone instanceof ElectronicItem, true) . PHP_EOL;
echo '$phone instanceof Product: ' . var_export($phone instanceof Product, true) . PHP_EOL;
echo '$rice instanceof ElectronicItem: ' . var_export($rice instanceof ElectronicItem, true) . PHP_EOL;
echo 'get_parent_class($phone): ' . get_parent_class($phone) . PHP_EOL;
echo "get_parent_class('ElectronicItem'): " . get_parent_class('ElectronicItem') . PHP_EOL;
echo 'Full chain: SmartPhone -> ' . implode(' -> ', class_parents($phone)) . PHP_EOL;

echo PHP_EOL . '--- Things that should fail ---' . PHP_EOL;
try {
    $phone->applyDiscount(120);
} catch (InvalidArgumentException $e) {
    echo 'Discount of 120%: ' . $e->getMessage() . PHP_EOL;
}
try {
    new FoodItem('Bread', 15.00, 'FD-003', '28/12/2026');
} catch (InvalidArgumentException $e) {
    echo 'Bad expiry date: ' . $e->getMessage() . PHP_EOL;
}
try {
    $plain = new Product('Notebook A4', 12.00, 'ST-001');
    echo $plain->sku;
} catch (Error $e) {
    echo 'Reading ->sku from outside: ' . $e->getMessage() . PHP_EOL;
}
echo 'Reading it through getSku() instead: ' . $phone->getSku() . PHP_EOL;
