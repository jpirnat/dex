<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Abilities\AbilityNotFoundException;
use Jp\Dex\Domain\Abilities\AbilityRepositoryInterface;
use Jp\Dex\Domain\Abilities\DexAbilityNotFoundException;
use Jp\Dex\Domain\Abilities\DexAbilityRepositoryInterface;
use Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface;
use Jp\Dex\Domain\Formats\FormatNotFoundException;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Stats\StatId;
use Jp\Dex\Domain\Stats\StatNameNotFoundException;
use Jp\Dex\Domain\Stats\StatNameRepositoryInterface;
use Jp\Dex\Domain\Usage\BattleDataAbilityPokemonRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;
use Jp\Dex\Presentation\IntlFormatterFactory;
use Jp\Dex\Presentation\MonthControlFormatter;

final class BattleDataAbilityModel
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
    private(set) array $ability = [];
    private(set) string $speedName = '';
    private(set) array $pokemons = [];


    public function __construct(
        private readonly FormatRepositoryInterface $formatRepository,
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly AbilityRepositoryInterface $abilityRepository,
        private readonly DexAbilityRepositoryInterface $dexAbilityRepository,
        private readonly DateModel $dateModel,
        private readonly IntlFormatterFactory $formatterFactory,
        private readonly MonthControlFormatter $monthFormatter,
        private readonly RatingQueriesInterface $ratingQueries,
        private readonly StatNameRepositoryInterface $statNameRepository,
        private readonly BattleDataAbilityPokemonRepositoryInterface $pokemonRepository,
    ) {}


    /**
     * Set data for the battle data ability page.
     */
    public function setData(
        string $month,
        string $formatIdentifier,
        int $rating,
        string $abilityIdentifier,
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
        $this->ability = [];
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
            $ability = $this->abilityRepository->getByIdentifier($abilityIdentifier);
        } catch (AbilityNotFoundException) {
            $this->redirect = "/battle-data/$month/$format->identifier/$rating";
            return;
        }

        try {
            $dexAbility = $this->dexAbilityRepository->getById(
                $versionGroup->id,
                $ability->id,
                $languageId,
            );
        } catch (DexAbilityNotFoundException) {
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
            . $format->name . ' - ' . $dexAbility['name'];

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
            'text' => $dexAbility['name'],
        ]];

        $this->ratings = $this->ratingQueries->getByMonthAndFormat(
            $thisMonth,
            $format->id,
        );
        $this->rating = $rating;

        $this->ability = [
            'identifier' => $dexAbility['identifier'],
            'name' => $dexAbility['name'],
            'description' => $dexAbility['description'],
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
            $ability->id,
            $languageId,
        );
        foreach ($pokemons as $pokemon) {
            $this->pokemons[] = $pokemon->toArray($formatter);
        }
    }
}
