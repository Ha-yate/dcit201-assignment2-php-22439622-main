<?php
declare(strict_types=1);

// Name: Wumbei Ayman Saani Wumbei
// Student ID: 22467023
// Question 3: Polymorphism

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}