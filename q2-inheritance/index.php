<?php
// Name: Gilbert Ofori Nti | Student ID: 10978730 | Question 2
declare(strict_types=1);

require __DIR__ . '/Products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2200, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $p) {
    echo $p->getSummary(), "\n";
}

$today = '2026-12-27';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku(), $food->isExpired($today) ? ' is expired' : ' is not expired', "\n";
}

$phone->applyDiscount(10);
echo 'After 10% off: ', $phone->getSummary(), "\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo 'Caught: ', $e->getMessage(), "\n";
}

echo 'SmartPhone instanceof Product: ', var_export($phone instanceof Product, true), "\n";
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent\n";
echo "Parent of $parent: ", get_parent_class($parent), "\n";
