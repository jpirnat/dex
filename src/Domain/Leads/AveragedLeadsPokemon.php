<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Leads;

use Jp\Dex\Presentation\IntlFormatter;

final readonly class AveragedLeadsPokemon
{
    public function __construct(
        private(set) int $rank,
        private(set) string $icon,
        private(set) int $numberOfMonths,
        private(set) string $identifier,
        private(set) string $name,
        private(set) float $usagePercent,
        private(set) int $raw,
        private(set) float $rawPercent,
    ) {}

    public function toArray(IntlFormatter $formatter): array
    {
        return [
            'rank' => $this->rank,
            'icon' => $this->icon,
            'showMovesetLink' => $this->numberOfMonths > 0,
            'identifier' => $this->identifier,
            'name' => $this->name,
            'usagePercent' => $this->usagePercent,
            'usagePercentText' => $formatter->formatPercent($this->usagePercent),
            'raw' => $this->raw,
            'rawText' => $formatter->formatNumber($this->raw),
            'rawPercent' => $this->rawPercent,
            'rawPercentText' => $formatter->formatPercent($this->rawPercent),
        ];
    }
}
