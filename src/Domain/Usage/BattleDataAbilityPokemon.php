<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Usage;

use Jp\Dex\Presentation\IntlFormatter;

final readonly class BattleDataAbilityPokemon
{
    public function __construct(
        private(set) string $icon,
        private(set) string $identifier,
        private(set) string $name,
        private(set) float $pokemonPercent,
        private(set) float $abilityPercent,
        private(set) float $usagePercent,
        private(set) float $usageChange,
        private(set) int $baseSpeed,
    ) {}

    public function toArray(IntlFormatter $formatter): array
    {
        return [
            'icon' => $this->icon,
            'identifier' => $this->identifier,
            'name' => $this->name,
            'pokemonPercent' => $this->pokemonPercent,
            'pokemonPercentText' => $formatter->formatPercent($this->pokemonPercent),
            'abilityPercent' => $this->abilityPercent,
            'abilityPercentText' => $formatter->formatPercent($this->abilityPercent),
            'usagePercent' => $this->usagePercent,
            'usagePercentText' => $formatter->formatPercent($this->usagePercent),
            'usageChange' => $this->usageChange,
            'usageChangeText' => $formatter->formatChange($this->usageChange),
            'baseSpeed' => $this->baseSpeed,
        ];
    }
}
