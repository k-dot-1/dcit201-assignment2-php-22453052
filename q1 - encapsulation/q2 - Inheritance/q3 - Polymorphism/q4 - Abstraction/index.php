<?php
// Name: Kelvin Owusu Lawson
// Student ID: 22453052
// Question 4
declare(strict_types=1);

require_once __DIR__ . "/CsvExporter.php";
require_once __DIR__ . "/MarkdownExporter.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output");
    }
    $path = "output/" . $basename . "." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ["Student ID" => "22453052", "Name" => "Kelvin Lawson", "Score" => 85],
    ["Student ID" => "22000001", "Name" => "Ama Mensah", "Score" => 78],
    ["Student ID" => "22000002", "Name" => "Kofi Boateng", "Score" => 64],
];

$exporters = [
    new CsvExporter("Lab Scores", "2026-12-29"),
    new MarkdownExporter("Lab Scores", "2026-12-29"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved to: " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Test", "2026-12-29");
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
