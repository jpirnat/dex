<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\BattleData\Usage\UsageRatedQueriesInterface;
use Jp\Dex\Domain\Formats\FormatId;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Presentation\IntlFormatterFactory;
use Jp\Dex\Presentation\MonthControlFormatter;

final class BattleDataMonthModel
{
    private(set) string $title = '';
    private(set) array $breadcrumbs = [];
    private(set) ?array $prevMonth = null;
    private(set) array $thisMonth = [];
    private(set) ?array $nextMonth = null;
    private(set) array $generations = [];


    public function __construct(
        private readonly DateModel $dateModel,
        private readonly IntlFormatterFactory $formatterFactory,
        private readonly MonthControlFormatter $monthFormatter,
        private readonly UsageRatedQueriesInterface $usageRatedQueries,
        private readonly FormatRepositoryInterface $formatRepository,
    ) {}


    /**
     * Set data for the battle data month page.
     */
    public function setData(
        string $month,
        LanguageId $languageId,
    ): void {
        $this->title = '';
        $this->breadcrumbs = [];
        $this->prevMonth = null;
        $this->thisMonth = [];
        $this->nextMonth = null;
        $this->generations = [];

        $this->dateModel->setMonth($month);
        $prevMonth = $this->dateModel->prevMonth;
        $thisMonth = $this->dateModel->thisMonth;
        $nextMonth = $this->dateModel->nextMonth;

        $formatter = $this->formatterFactory->createFor($languageId);
        $this->prevMonth = $this->monthFormatter->format($prevMonth, $formatter);
        $this->thisMonth = $this->monthFormatter->format($thisMonth, $formatter);
        $this->nextMonth = $this->monthFormatter->format($nextMonth, $formatter);

        $this->title = 'Porydex - Battle Data - ' . $this->thisMonth['name'];

        $this->breadcrumbs = [[
            'url' => '/battle-data',
            'text' => 'Battle Data',
        ],[
            'text' => $this->thisMonth['name'],
        ]];

        // Get the formats/ratings for this month.
        $formatRatings = $this->usageRatedQueries->getFormatRatings($thisMonth);

        // Re-organize the format/rating data.
        $formatIds = [];
        $ratings = [];
        foreach ($formatRatings as $formatRating) {
            /** @var FormatId $formatId */
            $formatId = $formatRating['formatId'];
            $rating = $formatRating['rating'];

            $fId = $formatId->value;
            $formatIds[$fId] = $formatId;
            $ratings[$fId][] = $rating;
        }

        // Get additional data for each format.
        foreach ($formatIds as $formatId) {
            $format = $this->formatRepository->getById($formatId, $languageId);

            $generation = $format->generationId->value;
            $this->generations[$generation]['generation'] = $generation;
            $this->generations[$generation]['formats'][] = [
                'identifier' => $format->identifier,
                'name' => $format->name,
                'ratings' => $ratings[$formatId->value] ?? [],
            ];
        }

        usort($this->generations, function (array $a, array $b): int {
            return $b['generation'] <=> $a['generation'];
        });
    }
}
