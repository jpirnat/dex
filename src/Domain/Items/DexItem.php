<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Items;

final class DexItem
{
    public function __construct(
        private(set) readonly string $icon,
        private(set) readonly string $identifier,
        private(set) readonly string $name,
        private(set) readonly string $description,
    ) {}

    public array $toArray {
        get => [
            'icon' => $this->icon,
            'identifier' => $this->identifier,
            'name' => $this->name,
            'description' => $this->description,
        ];
    }
}
