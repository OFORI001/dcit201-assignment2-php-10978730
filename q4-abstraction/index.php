<?php
// Name: Gilbert Ofori Nti | Student ID: 10978730 | Question 4
declare(strict_types=1);

require __DIR__ . '/Exporters.php';

$rows = [
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '10000003', 'Name' => 'Efua Owusu', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-27'),
    new MarkdownExporter('Lab Scores', '2026-12-27'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows), "\n";
    echo 'Saved to ', saveReport($exporter, $rows, 'lab-scores'), "\n\n";
}

try {
    new ReportExporter('Lab Scores', '2026-12-27');
} catch (Error $e) {
    echo 'Caught: ', $e->getMessage(), "\n";
}
