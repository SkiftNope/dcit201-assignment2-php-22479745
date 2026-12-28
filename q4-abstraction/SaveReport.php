<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 4: Abstraction

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $filePath = $outputFolder . '/' . $basename . '.' . $e->getFileExtension();

    $content = $e->export($rows);

    file_put_contents($filePath, $content);

    return 'output/' . $basename . '.' . $e->getFileExtension();
}