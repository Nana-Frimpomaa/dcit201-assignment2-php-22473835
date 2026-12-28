<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10943567', 'Name' => 'Ama Mensah', 'Lab 1' => 18, 'Lab 2' => 17, 'Total' => 35],
    ['Student ID' => '10987654', 'Name' => 'Kofi Boateng', 'Lab 1' => 15, 'Lab 2' => 19, 'Total' => 34],
    ['Student ID' => '10912345', 'Name' => 'Adjoa Asante, Jr.', 'Lab 1' => 20, 'Lab 2' => 16, 'Total' => 36],
    ['Student ID' => '10956789', 'Name' => 'Yaw Darko', 'Lab 1' => 12, 'Lab 2' => 14, 'Total' => 26],
];

$title = 'DCIT 201 Lab Scores';
$date = '2026-12-28';

$exporters = [
    new CsvExporter($title, $date),
    new MarkdownExporter($title, $date),
];

foreach ($exporters as $exporter) {
    echo '=== ' . get_class($exporter) . ' (.' . $exporter->getFileExtension() . ') ===' . PHP_EOL;
    echo $exporter->export($rows);
    echo 'Saved to: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

echo '=== Checks ===' . PHP_EOL;
foreach ($exporters as $exporter) {
    echo get_class($exporter) . ' is Exportable: ' . var_export($exporter instanceof Exportable, true)
        . ', uses Timestampable: ' . var_export(in_array('Timestampable', class_uses(ReportExporter::class), true), true)
        . PHP_EOL;
}
echo 'Stamp on its own: ' . $exporters[0]->stamp($date) . PHP_EOL;

echo PHP_EOL . '=== Things that should fail ===' . PHP_EOL;
try {
    $report = new ReportExporter($title, $date);
} catch (Error $e) {
    echo 'new ReportExporter(): ' . $e->getMessage() . PHP_EOL;
}
