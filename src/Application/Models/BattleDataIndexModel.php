<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use DateTimeImmutable;
use Jp\Dex\Domain\BattleData\Usage\UsageQueriesInterface;

final class BattleDataIndexModel
{
    private(set) array $breadcrumbs = [];
    private(set) array $years = [];

    public function __construct(
        private readonly UsageQueriesInterface $usageQueries,
    ) {}

    /**
     * Set data for the battle data index page.
     */
    public function setData(): void
    {
        $this->breadcrumbs = [[
            'text' => 'Battle Data',
        ]];
        $this->years = [];

        $months = $this->usageQueries->getMonths();
        uasort($months, function (DateTimeImmutable $a, DateTimeImmutable $b): int {
            if ($c = $b->format('Y') <=> $a->format('Y')) {
                return $c;
            }

            return $a->format('n') <=> $b->format('n');
        });

        $years = [];
        foreach ($months as $month) {
            $year = (int) $month->format('Y');

            $years[$year]['year'] = $year;
            $years[$year]['months'][] = [
                'value' => $month->format('Y-m'),
                'name' => $month->format('M'),
            ];
        }
        $this->years = array_values($years);
    }
}
