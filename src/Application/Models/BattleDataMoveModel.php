<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface;
use Jp\Dex\Domain\Formats\FormatNotFoundException;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\DexMoveNotFoundException;
use Jp\Dex\Domain\Moves\DexMoveRepositoryInterface;
use Jp\Dex\Domain\Moves\MoveNotFoundException;
use Jp\Dex\Domain\Moves\MoveRepositoryInterface;
use Jp\Dex\Domain\Stats\StatId;
use Jp\Dex\Domain\Stats\StatNameNotFoundException;
use Jp\Dex\Domain\Stats\StatNameRepositoryInterface;
use Jp\Dex\Domain\Usage\BattleDataMovePokemonRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;
use Jp\Dex\Presentation\IntlFormatterFactory;
use Jp\Dex\Presentation\MonthControlFormatter;

final class BattleDataMoveModel
{
    private(set) string $redirect = '';
    private(set) string $title = '';
    private(set) array $format = [];
    private(set) array $versionGroup = [];
    private(set) array $breadcrumbs = [];
    private(set) ?array $prevMonth = null;
    private(set) array $thisMonth = [];
    private(set) ?array $nextMonth = null;
    /** @var int[] $ratings */
    private(set) array $ratings = [];
    private(set) int $rating = 0;
    private(set) array $move = [];
    private(set) string $speedName = '';
    private(set) array $pokemons = [];

    public function __construct(
        private readonly FormatRepositoryInterface $formatRepository,
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly MoveRepositoryInterface $moveRepository,
        private readonly DexMoveRepositoryInterface $dexMoveRepository,
        private readonly DateModel $dateModel,
        private readonly IntlFormatterFactory $formatterFactory,
        private readonly MonthControlFormatter $monthFormatter,
        private readonly RatingQueriesInterface $ratingQueries,
        private readonly StatNameRepositoryInterface $statNameRepository,
        private readonly BattleDataMovePokemonRepositoryInterface $pokemonRepository,
    ) {}

    /**
     * Set data for the battle data move page.
     */
    public function setData(
        string $month,
        string $formatIdentifier,
        int $rating,
        string $moveIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = '';
        $this->format = [];
        $this->versionGroup = [];
        $this->breadcrumbs = [];
        $this->prevMonth = null;
        $this->thisMonth = [];
        $this->nextMonth = null;
        $this->ratings = [];
        $this->rating = 0;
        $this->move = [];
        $this->speedName = '';
        $this->pokemons = [];

        try {
            $format = $this->formatRepository->getByIdentifier(
                $formatIdentifier,
                $languageId,
            );
        } catch (FormatNotFoundException) {
            $this->redirect = "/battle-data/$month";
            return;
        }

        try {
            $versionGroup = $this->vgRepository->getById($format->versionGroupId);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = "/battle-data/$month";
            return; // This shouldn't happen.
        }

        try {
            $move = $this->moveRepository->getByIdentifier($moveIdentifier);
        } catch (MoveNotFoundException) {
            $this->redirect = "/battle-data/$month/$format->identifier/$rating";
            return;
        }

        try {
            $dexMove = $this->dexMoveRepository->getById(
                $versionGroup->id,
                $move->id,
                $languageId,
            );
        } catch (DexMoveNotFoundException) {
            $this->redirect = "/battle-data/$month/$format->identifier/$rating";
            return;
        }

        $this->dateModel->setMonthAndFormat($month, $format->id);
        $prevMonth = $this->dateModel->prevMonth;
        $thisMonth = $this->dateModel->thisMonth;
        $nextMonth = $this->dateModel->nextMonth;

        $formatter = $this->formatterFactory->createFor($languageId);
        $this->prevMonth = $this->monthFormatter->format($prevMonth, $formatter);
        $this->thisMonth = $this->monthFormatter->format($thisMonth, $formatter);
        $this->nextMonth = $this->monthFormatter->format($nextMonth, $formatter);

        $this->title = 'Porydex - Battle Data - ' . $this->thisMonth['name'] . ' '
            . $format->name . ' - ' . $dexMove->name;

        $this->format = [
            'identifier' => $format->identifier,
            'name' => $format->name,
        ];
        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
        ];

        $this->breadcrumbs = [[
            'url' => '/battle-data',
            'text' => 'Battle Data',
        ], [
            'url' => "/battle-data/$month",
            'text' => $this->thisMonth['name'],
        ], [
            'url' => "/battle-data/$month/$format->identifier/$rating",
            'text' => $format->name,
        ], [
            'text' => $dexMove->name,
        ]];

        $this->ratings = $this->ratingQueries->getByMonthAndFormat(
            $thisMonth,
            $format->id,
        );
        $this->rating = $rating;

        $this->move = [
            'identifier' => $dexMove->identifier,
            'name' => $dexMove->name,
            'description' => $dexMove->description,
        ];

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

        $pokemons = $this->pokemonRepository->getByMonth(
            $thisMonth,
            $prevMonth,
            $format->id,
            $rating,
            $move->id,
            $languageId,
        );
        foreach ($pokemons as $pokemon) {
            $this->pokemons[] = $pokemon->toArray($formatter);
        }
    }
}
