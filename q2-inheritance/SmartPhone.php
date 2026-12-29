<?php
declare(strict_types=1);

// Name: Mohammed Mubarak Abdul-Nasir
// Student ID: 22439622
// Question 2: Inheritance

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Storage: " . $this->storageGB . "GB";
    }
}
