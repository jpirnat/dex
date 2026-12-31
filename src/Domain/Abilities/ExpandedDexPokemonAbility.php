<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Abilities;

final class ExpandedDexPokemonAbility
{
    public function __construct(
        private(set) readonly string $identifier,
        private(set) readonly string $name,
        private(set) readonly string $description,
        private(set) readonly bool $isHiddenAbility,
    ) {}

    public array $toArray {
        get => [
            'identifier' => $this->identifier,
            'name' => $this->name,
            'description' => $this->description,
            'isHiddenAbility' => $this->isHiddenAbility,
        ];
    }

    /**
     * @param self[] $abilities
     */
    public static function toArray(array $abilities): array
    {
        $a = [];

        foreach ($abilities as $ability) {
            $a[] = $ability->toArray;
        }

        return $a;
    }
}
