<?php
declare(strict_types=1);

// Name: Mohammed Mubarak Abdul-Nasir
// Student ID: 22439622
// Question 3: Polymorphism

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
    }

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
