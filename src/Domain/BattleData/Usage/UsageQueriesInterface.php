<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\BattleData\Usage;

use DateTimeImmutable;
use Jp\Dex\Domain\Formats\FormatId;

interface UsageQueriesInterface
{
    /**
     * Get the months that have usage records.
     *
     * @return DateTimeImmutable[]
     */
    public function getMonths(): array;

    /**
     * Get the month of the oldest instance of data in this format.
     */
    public function getOldest(FormatId $formatId): ?DateTimeImmutable;

    /**
     * Get the month of the newest instance of data in this format.
     */
    public function getNewest(FormatId $formatId): ?DateTimeImmutable;
}
