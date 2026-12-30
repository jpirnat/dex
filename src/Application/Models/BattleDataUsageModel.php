<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\BattleData\Leads\LeadsRatedPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface;
use Jp\Dex\Domain\BattleData\Usage\UsageRatedQueriesInterface;
use Jp\Dex\Domain\Formats\FormatNotFoundException;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Stats\StatId;
use Jp\Dex\Domain\Stats\StatNameNotFoundException;
use Jp\Dex\Domain\Stats\StatNameRepositoryInterface;
use Jp\Dex\Domain\Usage\BattleDataUsagePokemonRepositoryInterface;
use Jp\Dex\Presentation\IntlFormatterFactory;
use Jp\Dex\Presentation\MonthControlFormatter;

final class BattleDataUsageModel
{
    private(set) string $redirect = '';

    private(set) string $title = '';
    private(set) array $format = [];
    private(set) array $breadcrumbs = [];
    private(set) ?array $prevMonth = null;
    private(set) array $thisMonth = [];
    private(set) ?array $nextMonth = null;
    /** @var int[] $ratings */
    private(set) array $ratings = [];
    private(set) int $rating;
    private(set) bool $showLeadsLink = false;
    private(set) string $myFormat = '';
    private(set) string $myRating = '';
    private(set) string $speedName = '';
    private(set) array $pokemons = [];
    private(set) array $months = [];

    public function __construct(
        private readonly FormatRepositoryInterface $formatRepository,
        private(set) readonly DateModel $dateModel,
        private readonly IntlFormatterFactory $formatterFactory,
        private readonly MonthControlFormatter $monthFormatter,
        private readonly RatingQueriesInterface $ratingQueries,
        private readonly LeadsRatedPokemonRepositoryInterface $leadsRatedPokemonRepository,
        private readonly StatNameRepositoryInterface $statNameRepository,
        private readonly BattleDataUsagePokemonRepositoryInterface $pokemonRepository,
        private readonly UsageRatedQueriesInterface $usageRatedQueries,
    ) {}

    /**
     * Set data for the battle data usage page.
     */
    public function setData(
        string $month,
        string $formatIdentifier,
        int $rating,
        string $myFormat,
        string $myRating,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = '';
        $this->format = [];
        $this->breadcrumbs = [];
        $this->prevMonth = null;
        $this->thisMonth = [];
        $this->nextMonth = null;
        $this->ratings = [];
        $this->rating = 0;
        $this->showLeadsLink = false;
        $this->myFormat = '';
        $this->myRating = '';
        $this->speedName = '';
        $this->pokemons = [];
        $this->months = [];

        // Get the format.
        try {
            $format = $this->formatRepository->getByIdentifier(
                $formatIdentifier,
                $languageId,
            );
        } catch (FormatNotFoundException) {
            $this->redirect = "/battle-data/$month";
            return;
        }

        // Get the previous month and the next month.
        $this->dateModel->setMonthAndFormat($month, $format->id);
        $prevMonth = $this->dateModel->prevMonth;
        $thisMonth = $this->dateModel->thisMonth;
        $nextMonth = $this->dateModel->nextMonth;

        $formatter = $this->formatterFactory->createFor($languageId);
        $this->prevMonth = $this->monthFormatter->format($prevMonth, $formatter);
        $this->thisMonth = $this->monthFormatter->format($thisMonth, $formatter);
        $this->nextMonth = $this->monthFormatter->format($nextMonth, $formatter);

        $this->title = 'Porydex - Battle Data - ' . $this->thisMonth['name']
            . ' ' . $format->name;

        $this->format = [
            'identifier' => $format->identifier,
            'name' => $format->name,
        ];

        $this->breadcrumbs = [[
            'url' => '/battle-data',
            'text' => 'Battle Data',
        ], [
            'url' => "/battle-data/$month",
            'text' => $this->thisMonth['name'],
        ], [
            'text' => $format->name,
        ]];

        // Get the ratings for this month.
        $this->ratings = $this->ratingQueries->getByMonthAndFormat(
            $thisMonth,
            $format->id,
        );
        $this->rating = $rating;

        // Does leads data exist for this month?
        $this->showLeadsLink = $this->leadsRatedPokemonRepository->hasAny(
            $thisMonth,
            $format->id,
            $rating,
        );

        $this->myFormat = $myFormat;
        $this->myRating = $myRating;

        try {
            $speedName = $this->statNameRepository->getByLanguageAndStat(
                $languageId,
                new StatId(StatId::SPEED),
            );
        } catch (StatNameNotFoundException) {
            $this->redirect = "/battle-data/$month";
            return; // This shouldn't happen.
        }
        $this->speedName = $speedName->name;

        // Get the Pokémon usage data.
        $pokemons = $this->pokemonRepository->getByMonth(
            $thisMonth,
            $prevMonth,
            $format->id,
            $rating,
            $languageId,
        );
        foreach ($pokemons as $pokemon) {
            $this->pokemons[] = $pokemon->toArray($formatter);
        }

        $months = $this->usageRatedQueries->getMonthsWithData(
            $format->id,
            $rating,
        );
        foreach ($months as $m) {
            $this->months[] = $this->monthFormatter->format($m, $formatter);
        }
    }
}
