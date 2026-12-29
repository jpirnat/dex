<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Usage;

use Jp\Dex\Presentation\IntlFormatter;

final readonly class BattleDataUsagePokemon
{
    public function __construct(
        private(set) int $rank,
        private(set) string $icon,
        private(set) string $identifier,
        private(set) string $name,
        private(set) float $usagePercent,
        private(set) float $usageChange,
        private(set) int $raw,
        private(set) float $rawPercent,
        private(set) int $real,
        private(set) float $realPercent,
        private(set) int $baseSpeed,
    ) {}

    public function toArray(IntlFormatter $formatter): array
    {
        return [
            'rank' => $this->rank,
            'icon' => $this->icon,
            'identifier' => $this->identifier,
            'name' => $this->name,
            'usagePercent' => $this->usagePercent,
            'usagePercentText' => $formatter->formatPercent($this->usagePercent),
            'usageChange' => $this->usageChange,
            'usageChangeText' => $formatter->formatChange($this->usageChange),
            'raw' => $this->raw,
            'rawText' => $formatter->formatNumber($this->raw),
            'rawPercent' => $this->rawPercent,
            'rawPercentText' => $formatter->formatPercent($this->rawPercent),
            'real' => $this->real,
            'realText' => $formatter->formatNumber($this->real),
            'realPercent' => $this->realPercent,
            'realPercentText' => $formatter->formatPercent($this->realPercent),
            'baseSpeed' => $this->baseSpeed,
        ];
    }
}
