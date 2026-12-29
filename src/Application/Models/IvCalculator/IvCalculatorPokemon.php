<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\IvCalculator;

use Jp\Dex\Domain\Types\DexType;

final class IvCalculatorPokemon
{
    /**
     * @param DexType[] $types
     * @param int[] $baseStats
     */
    public function __construct(
        private(set) readonly string $identifier,
        private(set) readonly string $name,
        private(set) readonly string $sprite,
        /** @var DexType[] $types */ private(set) readonly array $types,
        /** @var int[] $baseStats */ private(set) readonly array $baseStats,
        private(set) readonly int $bst,
    ) {}

    public array $asArray {
        get {
            $types = [];
            foreach ($this->types as $type) {
                $types[] = $type->asArray;
            }

            return [
                'identifier' => $this->identifier,
                'name' => $this->name,
                'sprite' => $this->sprite,
                'types' => $types,
                'baseStats' => $this->baseStats,
                'bst' => $this->bst,
            ];
        }
    }
}
