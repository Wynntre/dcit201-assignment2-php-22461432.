<?php
// Name: Edem Wynn Ankora | Student ID: 22461432 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/checkout.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200;
$totalFees = 0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal fees: GHS %.2f\n\n", $totalFees);

// Too short, then not starting with 0.
foreach (['024123', '2412345678'] as $phone) {
    try {
        new MobileMoney(Network::Telecel, $phone);
    } catch (InvalidArgumentException $e) {
        echo "Rejected '$phone': {$e->getMessage()}\n";
    }
}