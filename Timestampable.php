<?php
declare(strict_types=1);

// Name: Wumbei Ayman Saani Wumbei
// Student ID: 22467023
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}