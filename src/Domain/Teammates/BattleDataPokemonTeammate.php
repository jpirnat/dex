<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Teammates;

use Jp\Dex\Presentation\IntlFormatter;

final readonly class BattleDataPokemonTeammate
{
    public function __construct(
        private(set) string $icon,
        private(set) string $identifier,
        private(set) string $name,
        private(set) float $percent,
    ) {}

    public function toArray(IntlFormatter $formatter): array
    {
        return [
            'icon' => $this->icon,
            'showMovesetLink' => true, // TODO
            'identifier' => $this->identifier,
            'name' => $this->name,
            'percent' => $this->percent,
            'percentText' => $formatter->formatPercent($this->percent),
        ];
    }
}
