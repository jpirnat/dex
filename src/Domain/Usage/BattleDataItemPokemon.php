<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Usage;

use Jp\Dex\Presentation\IntlFormatter;

final readonly class BattleDataItemPokemon
{
    public function __construct(
        private(set) string $icon,
        private(set) string $identifier,
        private(set) string $name,
        private(set) float $pokemonPercent,
        private(set) float $itemPercent,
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
            'itemPercent' => $this->itemPercent,
            'itemPercentText' => $formatter->formatPercent($this->itemPercent),
            'usagePercent' => $this->usagePercent,
            'usagePercentText' => $formatter->formatPercent($this->usagePercent),
            'usageChange' => $this->usageChange,
            'usageChangeText' => $formatter->formatChange($this->usageChange),
            'baseSpeed' => $this->baseSpeed,
        ];
    }
}
