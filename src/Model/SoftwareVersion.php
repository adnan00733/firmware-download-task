<?php

namespace App\Model;

use Symfony\Component\Validator\Constraints as Assert;

class SoftwareVersion
{
    public ?string $id = null;

    #[Assert\NotBlank]
    public string $name = '';

    #[Assert\NotBlank]
    public string $systemVersion = '';

    #[Assert\NotBlank]
    public string $systemVersionAlt = '';

    public ?string $link = '';

    public ?string $st = '';

    public ?string $gd = '';

    public bool $latest = false;

    public int $position = 0;

    public static function fromArray(array $row, int $position = 0): self
    {
        $item = new self();
        $item->id = (string) ($row['id'] ?? self::generateId());
        $item->name = (string) ($row['name'] ?? '');
        $item->systemVersion = (string) ($row['system_version'] ?? '');
        $item->systemVersionAlt = (string) ($row['system_version_alt'] ?? '');
        $item->link = self::normalizeNullableString($row['link'] ?? '');
        $item->st = self::normalizeNullableString($row['st'] ?? '');
        $item->gd = self::normalizeNullableString($row['gd'] ?? '');
        $item->latest = (bool) ($row['latest'] ?? false);
        $item->position = $position;

        return $item;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id ?: self::generateId(),
            'name' => $this->name,
            'system_version' => $this->systemVersion,
            'system_version_alt' => $this->systemVersionAlt,
            'link' => $this->link ?: '',
            'st' => $this->st ?: '',
            'gd' => $this->gd ?: '',
            'latest' => $this->latest,
        ];
    }

    public static function generateId(): string
    {
        return bin2hex(random_bytes(8));
    }

    private static function normalizeNullableString(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? '' : $value;
    }
}
