<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->tableLine($columns) . "\n"
            . $this->tableLine($divider);
    }

    protected function formatRow(array $row): string
    {
        return $this->tableLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return "\n_" . parent::formatFooter($count) . '_';
    }

    private function tableLine(array $cells): string
    {
        $cells = array_map(fn (mixed $cell): string => str_replace('|', '\|', (string) $cell), $cells);
        return '| ' . implode(' | ', $cells) . ' |';
    }
}
