<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Counters;

use Jp\Dex\Presentation\IntlFormatter;

final readonly class BattleDataPokemonCounter
{
    public function __construct(
        private(set) string $icon,
        private(set) string $identifier,
        private(set) string $name,
        private(set) float $score,
        private(set) float $percent,
        private(set) float $standardDeviation,
        private(set) float $percentKnockedOut,
        private(set) float $percentSwitchedOut,
    ) {}

    public function toArray(IntlFormatter $formatter): array
    {
        return [
            'icon' => $this->icon,
            'showMovesetLink' => true, // TODO
            'identifier' => $this->identifier,
            'name' => $this->name,
            'score' => $this->score,
            'scoreText' => $formatter->formatNumber($this->score),
            'percent' => $this->percent,
            'percentText' => $formatter->formatPercent($this->percent),
            'standardDeviation' => $this->standardDeviation,
            'standardDeviationText' => $formatter->formatNumber($this->standardDeviation),
            'percentKnockedOut' => $this->percentKnockedOut,
            'percentKnockedOutText' => $formatter->formatPercent($this->percentKnockedOut),
            'percentSwitchedOut' => $this->percentSwitchedOut,
            'percentSwitchedOutText' => $formatter->formatPercent($this->percentSwitchedOut),
        ];
    }
}
