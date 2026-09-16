<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use DateTimeImmutable;
use Jp\Dex\Application\Models\StatsIndexModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class StatsIndexView
{
    public function __construct(
        private StatsIndexModel $statsIndexModel,
    ) {}

    /**
     * Get data for the stats index page.
     */
    public function getData(): ResponseInterface
    {
        // Get months. Sort by year ascending, month ascending.
        $months = $this->statsIndexModel->months;
        uasort($months, function (DateTimeImmutable $a, DateTimeImmutable $b): int {
            $comparison = $b->format('Y') <=> $a->format('Y');
            if ($comparison) {
                return $comparison;
            }

            return $a->format('n') <=> $b->format('n');
        });

        // Restructure the data for the template.
        $years = [];
        foreach ($months as $month) {
            $year = (int) $month->format('Y');

            $years[$year]['year'] = $year;
            $years[$year]['months'][] = [
                'value' => $month->format('Y-m'),
                'name' => $month->format('M'),
            ];
        }
        $years = array_values($years);

        // Navigational breadcrumbs.
        $breadcrumbs = [[
            'text' => 'Battle Data',
        ]];

        return new JsonResponse([
            'data' => [
                'title' => 'Porydex - Battle Data',

                'breadcrumbs' => $breadcrumbs,

                'years' => $years,
            ]
        ]);
    }
}
