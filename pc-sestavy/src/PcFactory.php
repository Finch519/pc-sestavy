<?php
declare(strict_types=1);

/**
 * Factory pattern: z CSV řádku vytvoří objekt Pc.
 */
final class PcFactory
{
    /**
     * @param array<string, string> $row
     */
    public function fromCsvRow(array $row): Pc
    {
        return new Pc(
            id: trim($row['ID'] ?? ''),
            name: trim($row['Name'] ?? ''),
            price: (int)preg_replace('/\D/', '', (string)($row['Price'] ?? '0')),
            description: trim($row['Description'] ?? ''),
            gpuBrandId: (int)trim($row['gpu_brand_id'] ?? '0'),
            gpuSeries: trim($row['gpu_series'] ?? ''),
            cpuBrandId: (int)trim($row['cpu_brand_id'] ?? '0'),
            cpuSeries: trim($row['cpu_series'] ?? ''),
            storageTypeId: (int)trim($row['storage_type_id'] ?? '0'),
            storageCapacity: trim($row['storage_capacity'] ?? '')
        );
    }
}
