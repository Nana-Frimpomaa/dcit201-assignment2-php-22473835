<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 3: Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 1111 1111 4242'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo "--- checkout() for GHS $amount ---" . PHP_EOL;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}
printf('%sTotal of all fees: GHS %.2f%s', PHP_EOL, $totalFees, PHP_EOL);

echo PHP_EOL . '--- Other networks ---' . PHP_EOL;
echo checkout(new MobileMoney(Network::Telecel, '0201112233'), 50.00) . PHP_EOL;
echo checkout(new MobileMoney(Network::from('AirtelTigo'), '0571234567'), 50.00) . PHP_EOL;
echo "Network::tryFrom('Vodafone'): " . var_export(Network::tryFrom('Vodafone'), true) . PHP_EOL;

echo PHP_EOL . '--- Things that should fail ---' . PHP_EOL;
foreach (['12345', '1241234567', '02412345ab'] as $badNumber) {
    try {
        new MobileMoney(Network::MTN, $badNumber);
    } catch (InvalidArgumentException $e) {
        echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
    }
}
try {
    new CardPayment('1234');
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}
