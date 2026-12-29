<?php
declare(strict_types=1);

// Name: Wumbei Ayman Saani Wumbei
// Student ID: 22467023
// Question 4: Abstraction

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output', 0777, true);
    }

    $path = 'output/' . $basename . '.' . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return $path;
}