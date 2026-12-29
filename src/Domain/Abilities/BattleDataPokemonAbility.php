<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Abilities;

use Jp\Dex\Presentation\IntlFormatter;

final readonly class BattleDataPokemonAbility
{
    public function __construct(
        private(set) string $identifier,
        private(set) string $name,
        private(set) float $percent,
        private(set) float $change,
    ) {}

    public function toArray(IntlFormatter $formatter): array
    {
        return [
            'identifier' => $this->identifier,
            'name' => $this->name,
            'percent' => $this->percent,
            'percentText' => $formatter->formatPercent($this->percent),
            'change' => $this->change,
            'changeText' => $formatter->formatChange($this->change),
        ];
    }
}
