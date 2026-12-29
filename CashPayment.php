<?php
declare(strict_types=1);

// Name: Wumbei Ayman Saani Wumbei
// Student ID: 22467023
// Question 3: Polymorphism

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}