<?php
declare(strict_types=1);

/**
 * Třída Pc reprezentuje jeden počítač.
 */
final class Pc
{
    public function __construct(
        private string $id,
        private string $name,
        private int $price,
        private string $description,
        private int $gpuBrandId,
        private string $gpuSeries,
        private int $cpuBrandId,
        private string $cpuSeries,
        private int $storageTypeId,
        private string $storageCapacity
    ) {}

    public function id(): string { return $this->id; }
    public function name(): string { return $this->name; }
    public function price(): int { return $this->price; }
    public function description(): string { return $this->description; }

    public function gpuBrandId(): int { return $this->gpuBrandId; }
    public function gpuSeries(): string { return $this->gpuSeries; }

    public function cpuBrandId(): int { return $this->cpuBrandId; }
    public function cpuSeries(): string { return $this->cpuSeries; }

    public function storageTypeId(): int { return $this->storageTypeId; }
    public function storageCapacity(): string { return $this->storageCapacity; }

    /**
     * Vrátí data jako asociativní pole (hodí se pro šablonu).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'ID' => $this->id,
            'Name' => $this->name,
            'Price' => (string)$this->price,
            'Description' => $this->description,
            'gpu_brand_id' => $this->gpuBrandId,
            'gpu_series' => $this->gpuSeries,
            'cpu_brand_id' => $this->cpuBrandId,
            'cpu_series' => $this->cpuSeries,
            'storage_type_id' => $this->storageTypeId,
            'storage_capacity' => $this->storageCapacity,
        ];
    }
}
