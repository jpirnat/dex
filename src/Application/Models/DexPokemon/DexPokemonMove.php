<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\DexPokemon;

use Jp\Dex\Domain\Categories\DexCategory;
use Jp\Dex\Domain\Types\DexType;

final class DexPokemonMove
{
    public function __construct(
        private(set) readonly array $versionGroupData,
        private(set) readonly string $identifier,
        private(set) readonly string $name,
        private(set) readonly DexType $type,
        private(set) readonly DexCategory $category,
        private(set) readonly int $pp,
        private(set) readonly int $power,
        private(set) readonly int $accuracy,
        private(set) readonly string $description,
    ) {}

    public array $asArray {
        get => [
            'vgData' => $this->versionGroupData,
            'identifier' => $this->identifier,
            'name' => $this->name,
            'type' => $this->type->asArray,
            'category' => $this->category->asArray,
            'pp' => $this->pp,
            'power' => $this->power,
            'accuracy' => $this->accuracy,
            'description' => $this->description,
        ];
    }
}
