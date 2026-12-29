<?php
declare(strict_types=1);

// Name: Mohammed Mubarak Abdul-nasir
// Student ID: 22439622
// Question 3: Polymorphism

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Amount: GHS " . number_format($amount, 2)
        . "\nPayment Method: " . $method->getName()
        . "\nFee: GHS " . number_format($fee, 2)
        . "\nTotal: GHS " . number_format($total, 2);
}
