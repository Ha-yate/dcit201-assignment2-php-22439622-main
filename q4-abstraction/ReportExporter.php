<?php
declare(strict_types=1);

// Name: Mohammed Mubarak Abdul-Nasir
// Student ID: 22439622
// Question 4: Abstraction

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
        return "\nTotal Records: " . $count . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = array_keys($rows[0] ?? []);

        $report = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $report .= $this->formatRow($row) . "\n";
        }

        $report .= $this->formatFooter(count($rows));

        return $report;
    }
}
