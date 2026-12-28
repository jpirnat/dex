<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\EggGroups;

final class DexEggGroup
{
    public function __construct(
        private(set) readonly string $identifier,
        private(set) readonly string $name,
    ) {}

    public array $asArray {
        get => [
            'identifier' => $this->identifier,
            'name' => $this->name,
        ];
    }
}
