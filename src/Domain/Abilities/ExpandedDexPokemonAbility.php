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

    public array $asArray {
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
    public static function asArray(array $abilities): array
    {
        $a = [];

        foreach ($abilities as $ability) {
            $a[] = $ability->asArray;
        }

        return $a;
    }
}
