<?php
// Name: Kelvin Owusu Lawson
// Student ID: 22453052
// Question 4
declare(strict_types=1);

require_once __DIR__ . "/ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";
        $header .= "| " . implode(" | ", $columns) . " |\n";
        $header .= "|" . str_repeat(" --- |", count($columns)) . "\n";
        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        // blank lines so the footer is not part of the table
        return "\nRecords: " . $count . "\n\n" . $this->stamp($this->date) . "\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
