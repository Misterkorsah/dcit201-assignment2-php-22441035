<?php
declare(strict_types=1);

// Name: Emmanuel Arku Korsah
// Student ID: 22441035
// Question 3: Polymorphism

require_once 'Payment.php';

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$totalFees = 0.0;

echo "CAMPUS SHOP CHECKOUT\n\n";

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";

    $totalFees += $payment->getFee(200.00);
}

echo "\nTOTAL FEES: GHS " . number_format($totalFees, 2) . "\n";

// Invalid phone number test
echo "\nINVALID PHONE TEST\n";

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}