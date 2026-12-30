<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Abilities;

final class DexPokemonAbility
{
    public function __construct(
        private(set) readonly string $identifier,
        private(set) readonly string $name,
        private(set) readonly bool $isHiddenAbility,
    ) {}

    public array $asArray {
        get => [
            'identifier' => $this->identifier,
            'name' => $this->name,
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
