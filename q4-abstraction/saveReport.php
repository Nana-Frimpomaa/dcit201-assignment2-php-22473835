<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
    if (!is_dir($folder) && !mkdir($folder, 0777, true)) {
        throw new RuntimeException("Could not create the folder $folder.");
    }

    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents(__DIR__ . '/' . $path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not write $path.");
    }

    return $path;
}
