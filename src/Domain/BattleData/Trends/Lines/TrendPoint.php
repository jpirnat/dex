<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\BattleData\Trends\Lines;

use DateTimeImmutable;

final readonly class TrendPoint
{
    public function __construct(
        private(set) DateTimeImmutable $date,
        private(set) float $value,
    ) {}
}
