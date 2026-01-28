<?php
declare(strict_types=1);

/**
 * Repository: načte data z CSV a vrátí pole Pc objektů.
 */
final class PcRepository
{
    public function __construct(private PcFactory $factory) {}

    /**
     * @return Pc[]
     */
    public function loadFromCsv(string $path): array
    {
        if (!is_file($path)) {
            throw new RuntimeException("CSV soubor nenalezen: {$path}");
        }

        $h = fopen($path, 'r');
        if ($h === false) {
            throw new RuntimeException("Nelze otevřít CSV: {$path}");
        }

        // detekce oddělovače podle první řádky
        $firstLine = fgets($h);
        if ($firstLine === false) {
            fclose($h);
            return [];
        }
        $delim = str_contains($firstLine, ';') ? ';' : ',';
        rewind($h);

        $header = fgetcsv($h, 0, $delim);
        if ($header === false) {
            fclose($h);
            return [];
        }

        $header = array_map([$this, 'cleanHeaderCell'], $header);

        $pcs = [];
        while (($row = fgetcsv($h, 0, $delim)) !== false) {
            $row = array_map('trim', $row);
            $assoc = $this->combineHeaderRow($header, $row);
            $pcs[] = $this->factory->fromCsvRow($assoc);
        }

        fclose($h);
        return $pcs;
    }

    private function cleanHeaderCell(string $s): string
    {
        $s = trim($s);
        // odstranění BOM
        return preg_replace('/^\xEF\xBB\xBF/', '', $s);
    }

    /**
     * @param string[] $header
     * @param string[] $row
     * @return array<string, string>
     */
    private function combineHeaderRow(array $header, array $row): array
    {
        $assoc = [];
        $count = min(count($header), count($row));
        for ($i = 0; $i < $count; $i++) {
            $assoc[(string)$header[$i]] = (string)$row[$i];
        }
        return $assoc;
    }
}
