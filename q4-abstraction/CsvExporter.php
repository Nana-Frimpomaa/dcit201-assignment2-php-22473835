<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->joinValues($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->joinValues(array_values($row));
    }

    private function joinValues(array $values): string
    {
        return implode(',', array_map([$this, 'escape'], $values));
    }

    private function escape(mixed $value): string
    {
        $text = (string) $value;
        if (strpbrk($text, ",\"\n") !== false) {
            return '"' . str_replace('"', '""', $text) . '"';
        }
        return $text;
    }
}
