<?php

namespace App\Service;

use App\Model\SoftwareVersion;
use RuntimeException;

class SoftwareVersionRepository
{
    public function __construct(
        private readonly string $appSoftwareVersionsStoragePath,
        private readonly string $appSoftwareVersionsSeedPath,
    ) {
    }

    public function findAll(): array
    {
        $this->initializeStorage();

        $rows = json_decode((string) file_get_contents($this->appSoftwareVersionsStoragePath), true, 512, JSON_THROW_ON_ERROR);

        return array_map(
            static fn (array $row, int $position) => SoftwareVersion::fromArray($row, $position),
            $rows,
            array_keys($rows)
        );
    }

    public function find(string $id): ?SoftwareVersion
    {
        foreach ($this->findAll() as $item) {
            if ($item->id === $id) {
                return $item;
            }
        }

        return null;
    }

    public function save(SoftwareVersion $softwareVersion): void
    {
        $all = $this->findAll();
        $updated = false;

        if (!$softwareVersion->id) {
            $softwareVersion->id = SoftwareVersion::generateId();
        }

        foreach ($all as $index => $item) {
            if ($item->id === $softwareVersion->id) {
                $softwareVersion->position = $item->position;
                $all[$index] = $softwareVersion;
                $updated = true;
                break;
            }
        }

        if (!$updated) {
            $softwareVersion->position = count($all);
            $all[] = $softwareVersion;
        }

        $this->assertUnique($softwareVersion, $all);
        $this->writeAll($all);
    }

    public function delete(string $id): void
    {
        $all = array_values(array_filter(
            $this->findAll(),
            static fn (SoftwareVersion $item) => $item->id !== $id
        ));

        $this->writeAll($all);
    }

    public function initializeStorage(): void
    {
        if (file_exists($this->appSoftwareVersionsStoragePath)) {
            return;
        }

        $dir = dirname($this->appSoftwareVersionsStoragePath);
        if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
            throw new RuntimeException('Unable to create storage directory.');
        }

        $seedRows = json_decode((string) file_get_contents($this->appSoftwareVersionsSeedPath), true, 512, JSON_THROW_ON_ERROR);
        $normalized = [];

        foreach ($seedRows as $position => $row) {
            $normalized[] = SoftwareVersion::fromArray($row, $position)->toArray();
        }

        file_put_contents(
            $this->appSoftwareVersionsStoragePath,
            json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)
        );
    }

    private function writeAll(array $all): void
    {
        $rows = array_map(
            static fn (SoftwareVersion $item) => $item->toArray(),
            $all
        );

        file_put_contents(
            $this->appSoftwareVersionsStoragePath,
            json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)
        );
    }

    private function assertUnique(SoftwareVersion $softwareVersion, array $all): void
    {
        foreach ($all as $item) {
            if ($item->id === $softwareVersion->id) {
                continue;
            }

            if (
                strcasecmp($item->name, $softwareVersion->name) === 0 &&
                strcasecmp($item->systemVersionAlt, $softwareVersion->systemVersionAlt) === 0
            ) {
                throw new RuntimeException('This product name and system version alt already exist.');
            }
        }
    }
}
