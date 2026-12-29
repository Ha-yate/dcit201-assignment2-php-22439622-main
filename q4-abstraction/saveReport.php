<?php
declare(strict_types=1);

// Name: Mohammed Mubarak Abdul-Nasir
// Student ID: 22439622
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
