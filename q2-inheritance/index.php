<?php
declare(strict_types=1);


require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-27';
$milk = new FoodItem('Milk', 15, 'FD-001', '2026-12-20');
$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-002', '2027-05-01');
$speaker = new ElectronicItem('Speaker', 350, 'EL-001', 12);
$phone = new SmartPhone('Campus Phone', 2400, 'PH-001', 24, 128);

foreach ([$milk, $rice] as $food) {
    $status = $food->isExpired($today) ? 'expired' : 'valid';
    echo $food->getSummary(), " | $status", PHP_EOL;
}
echo $speaker->getSummary(), PHP_EOL;
echo $phone->getSummary(), PHP_EOL;
$phone->applyDiscount(10);
echo 'After 10% off = ', $phone->getSummary(), PHP_EOL;
echo 'Phone is a Product? ', ($phone instanceof Product ? 'yes' : 'no'), PHP_EOL;
echo 'Parent = ', get_parent_class($phone), PHP_EOL;
echo 'Grandparent = ', get_parent_class(ElectronicItem::class), PHP_EOL;
