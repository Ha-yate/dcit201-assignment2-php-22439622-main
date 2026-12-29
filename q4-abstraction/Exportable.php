<?php
declare(strict_types=1);

// Name: Mohammed Mubarak Abdul-Nasir
// Student ID: 22439622
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
