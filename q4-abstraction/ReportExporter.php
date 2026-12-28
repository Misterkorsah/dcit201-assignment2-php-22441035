<?php
declare(strict_types=1);

// Name: Emmanuel Arku Korsah
// Student ID: 22441035
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    protected function getTimestamp(): string
    {
        return date('Y-m-d H:i:s');
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\nRecords: " . $count .
            "\nGenerated: " . $this->getTimestamp();
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->title . "\nNo records found.";
        }

        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map('strval', $row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";
        $header .= "| " . implode(' | ', $columns) . " |\n";
        $header .= "| " . implode(' | ', array_fill(0, count($columns), '---')) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(' | ', array_map('strval', $row)) . " |";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $directory = __DIR__ . '/output';

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $filename = $directory . '/' . $basename . '.' .
        $exporter->getFileExtension();

    file_put_contents($filename, $exporter->export($rows));

    return $filename;
}