<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567890123456'),
    new CashPayment(),
    new BankTransfer('GCB')
];

$amount = 200;
$totalFees = 0;

// Process each payment
foreach ($payments as $payment) {
    echo checkout($payment, $amount);
    echo "\n\n";

    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "Total Fees: GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\nTesting invalid mobile money number:\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, '12345');
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}