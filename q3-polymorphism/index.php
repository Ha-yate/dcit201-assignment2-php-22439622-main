<?php
declare(strict_types=1);

// Name: Mohammed Mubarak Abdul-nasir
// Student ID: 22439622
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';

// Creating payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

// Processing payments
$totalFees = 0;

echo "CHECKOUT PAYMENT METHODS\n\n";

foreach ($payments as $payment) {
    echo checkout($payment, 200) . "\n\n";

    $totalFees += $payment->getFee(200);
}

echo "TOTAL FEES: GHS " . number_format($totalFees, 2) . "\n";

// Testing invalid mobile money phone number
echo "\nINVALID PHONE NUMBER TEST\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid phone number rejected: " . $e->getMessage() . "\n";
}
