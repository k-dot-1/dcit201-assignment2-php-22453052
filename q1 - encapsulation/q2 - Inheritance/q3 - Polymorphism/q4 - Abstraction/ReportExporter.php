<?php
// Name: Kelvin Owusu Lawson
// Student ID: 22453052
// Question 4
declare(strict_types=1);

require_once __DIR__ . "/Exportable.php";
require_once __DIR__ . "/Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . "\n" . $this->stamp($this->date) . "\n";
    }

    final public function export(array $rows): string
    {
        // if there are no rows there are no column names
        $columns = count($rows) > 0 ? array_keys(reset($rows)) : [];

        $output = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}
