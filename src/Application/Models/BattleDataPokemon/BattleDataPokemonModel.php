<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\BattleDataPokemon;

use DateTimeImmutable;
use Jp\Dex\Application\Models\DateModel;
use Jp\Dex\Domain\Abilities\BattleDataPokemonAbilityRepositoryInterface;
use Jp\Dex\Domain\BattleData\Moveset\MovesetPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Moveset\MovesetRatedPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface;
use Jp\Dex\Domain\BattleData\Usage\UsageRatedQueriesInterface;
use Jp\Dex\Domain\Counters\BattleDataPokemonCounterRepositoryInterface;
use Jp\Dex\Domain\Formats\FormatNotFoundException;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Items\BattleDataPokemonItemRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\BattleDataPokemonMoveRepositoryInterface;
use Jp\Dex\Domain\Pokemon\ExpandedDexPokemonRepositoryInterface;
use Jp\Dex\Domain\Pokemon\PokemonNotFoundException;
use Jp\Dex\Domain\Pokemon\PokemonRepositoryInterface;
use Jp\Dex\Domain\Pokemon\VgPokemonNotFoundException;
use Jp\Dex\Domain\Stats\DexStatRepositoryInterface;
use Jp\Dex\Domain\Teammates\BattleDataPokemonTeammateRepositoryInterface;
use Jp\Dex\Domain\Types\BattleDataPokemonTeraTypeRepositoryInterface;
use Jp\Dex\Domain\Types\DexType;
use Jp\Dex\Domain\Usage\BattleDataUsagePokemonRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;
use Jp\Dex\Presentation\IntlFormatterFactory;
use Jp\Dex\Presentation\MonthControlFormatter;

final class BattleDataPokemonModel
{
    private(set) string $redirect = '';

    private(set) string $title = '';
    private(set) array $format = [];
    private(set) array $versionGroup = [];
    private(set) array $breadcrumbs = [];
    private(set) array $prevMonth = [];
    private(set) array $thisMonth = [];
    private(set) array $nextMonth = [];
    /** @var int[] $ratings */
    private(set) array $ratings = [];
    private(set) int $rating = 0;
    private(set) ?array $prevRank = null;
    private(set) ?array $nextRank = null;

    private(set) array $pokemon = [];
    private(set) array $stats = [];
    private(set) ?int $rawCount = null;
    private(set) ?float $averageWeight = null;
    private(set) ?int $viabilityCeiling = null;
    private(set) array $abilities = [];
    private(set) array $items = [];
    private(set) array $spreads = [];
    private(set) array $moves = [];
    private(set) array $teraTypes = [];
    private(set) array $teammates = [];
    private(set) array $counters = [];
    private(set) array $months = [];

    public function __construct(
        private readonly FormatRepositoryInterface $formatRepository,
        private readonly PokemonRepositoryInterface $pokemonRepository,
        private readonly ExpandedDexPokemonRepositoryInterface $expandedDexPokemonRepository,
        private readonly DateModel $dateModel,
        private readonly IntlFormatterFactory $formatterFactory,
        private readonly MonthControlFormatter $monthFormatter,
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly RatingQueriesInterface $ratingQueries,
        private readonly BattleDataUsagePokemonRepositoryInterface $battleDataUsagePokemonRepository,
        private readonly DexStatRepositoryInterface $dexStatRepository,
        private readonly MovesetPokemonRepositoryInterface $movesetPokemonRepository,
        private readonly MovesetRatedPokemonRepositoryInterface $movesetRatedPokemonRepository,
        private readonly BattleDataPokemonAbilityRepositoryInterface $abilityRepository,
        private readonly BattleDataPokemonItemRepositoryInterface $itemRepository,
        private readonly SpreadModel $spreadModel,
        private readonly BattleDataPokemonMoveRepositoryInterface $moveRepository,
        private readonly BattleDataPokemonTeraTypeRepositoryInterface $teraTypeRepository,
        private readonly BattleDataPokemonTeammateRepositoryInterface $teammateRepository,
        private readonly BattleDataPokemonCounterRepositoryInterface $counterRepository,
        private readonly UsageRatedQueriesInterface $usageRatedQueries,
    ) {}

    /**
     * Set data for the battle data Pokémon page.
     */
    public function setData(
        string $month,
        string $formatIdentifier,
        int $rating,
        string $pokemonIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = '';
        $this->format = [];
        $this->versionGroup = [];
        $this->breadcrumbs = [];
        $this->prevMonth = [];
        $this->thisMonth = [];
        $this->nextMonth = [];
        $this->ratings = [];
        $this->rating = 0;

        $this->pokemon = [];
        $this->stats = [];
        $this->rawCount = null;
        $this->averageWeight = null;
        $this->viabilityCeiling = null;
        $this->abilities = [];
        $this->items = [];
        $this->spreads = [];
        $this->moves = [];
        $this->teraTypes = [];
        $this->teammates = [];
        $this->counters = [];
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

        try {
            $versionGroup = $this->vgRepository->getById($format->versionGroupId);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = "/battle-data/$month";
            return; // This shouldn't happen.
        }

        try {
            $pokemon = $this->pokemonRepository->getByIdentifier($pokemonIdentifier);
        } catch (PokemonNotFoundException) {
            $this->redirect = "/battle-data/$month/$format->identifier/$rating";
            return;
        }

        try {
            $expandedDexPokemon = $this->expandedDexPokemonRepository->getById(
                $format->versionGroupId,
                $pokemon->id,
                $languageId,
            );
        } catch (VgPokemonNotFoundException) {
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
            . $format->name . ' - ' . $expandedDexPokemon->name;

        $this->format = [
            'identifier' => $format->identifier,
            'smogonGenerationIdentifier' => $format->smogonGenerationIdentifier,
            'smogonFormatIdentifier' => $format->smogonFormatIdentifier,
            'fieldSize' => $format->fieldSize,
        ];

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
            'hasAbilities' => $versionGroup->hasAbilities,
            'hasHeldItems' => $versionGroup->id->hasHeldItems(),
            'hasTeraTypes' => $versionGroup->id->hasTeraTypes(),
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
            'text' => $expandedDexPokemon->name,
        ]];

        $this->ratings = $this->ratingQueries->getByMonthAndFormat(
            $thisMonth,
            $format->id,
        );
        $this->rating = $rating;

        $thisRank = $this->battleDataUsagePokemonRepository->getByPokemon(
            $thisMonth,
            $format->id,
            $rating,
            $pokemon->id,
            $languageId,
        );
        if (!$thisRank) {
            $this->redirect = "/battle-data/$month/$format->identifier/$rating";
            return;
        }
        $this->prevRank = $this->battleDataUsagePokemonRepository->getByRank(
            $thisMonth,
            $format->id,
            $rating,
            $thisRank['rank'] - 1,
            $languageId,
        );
        $this->nextRank = $this->battleDataUsagePokemonRepository->getByRank(
            $thisMonth,
            $format->id,
            $rating,
            $thisRank['rank'] + 1,
            $languageId,
        );

        $this->pokemon = [
            'identifier' => $expandedDexPokemon->identifier,
            'name' => $expandedDexPokemon->name,
            'sprite' => $expandedDexPokemon->sprite,
            'types' => DexType::asArray($expandedDexPokemon->types),
            'baseStats' => $expandedDexPokemon->baseStats,
            'bst' => $expandedDexPokemon->bst,
            'smogonDexIdentifier' => $pokemon->smogonDexIdentifier,
        ];

        $this->stats = $this->dexStatRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );

        $movesetPokemon = $this->movesetPokemonRepository->getByMonthAndFormatAndPokemon(
            $thisMonth,
            $format->id,
            $pokemon->id,
        );
        $movesetRatedPokemon = $this->movesetRatedPokemonRepository->getByMonthAndFormatAndRatingAndPokemon(
            $thisMonth,
            $format->id,
            $rating,
            $pokemon->id,
        );
        $this->rawCount = $movesetPokemon?->rawCount;
        $this->averageWeight = $movesetRatedPokemon?->averageWeight;
        $this->viabilityCeiling = $movesetPokemon?->viabilityCeiling;

        $abilities = $this->abilityRepository->getByMonth(
            $thisMonth,
            $prevMonth,
            $format->id,
            $rating,
            $pokemon->id,
            $languageId,
        );
        foreach ($abilities as $ability) {
            $this->abilities[] = $ability->toArray($formatter);
        }

        $items = $this->itemRepository->getByMonth(
            $thisMonth,
            $prevMonth,
            $format->id,
            $rating,
            $pokemon->id,
            $format->versionGroupId,
            $languageId,
        );
        foreach ($items as $item) {
            $this->items[] = $item->toArray($formatter);
        }

        $this->spreads = $this->spreadModel->getSpreads(
            DateTimeImmutable::createFromInterface($thisMonth),
            $format,
            $rating,
            $pokemon->id,
            $expandedDexPokemon,
            $languageId,
            $formatter,
        );

        $moves = $this->moveRepository->getByMonth(
            $thisMonth,
            $prevMonth,
            $format->id,
            $rating,
            $pokemon->id,
            $format->versionGroupId,
            $languageId,
        );
        foreach ($moves as $move) {
            $this->moves[] = $move->toArray($formatter, $versionGroup->id);
        }

        if ($format->versionGroupId->hasTeraTypes()) {
            $teraTypes = $this->teraTypeRepository->getByMonth(
                $thisMonth,
                $prevMonth,
                $format->id,
                $rating,
                $pokemon->id,
                $languageId,
            );
            foreach ($teraTypes as $teraType) {
                $this->teraTypes[] = $teraType->toArray($formatter);
            }
        }

        $teammates = $this->teammateRepository->getByMonth(
            $thisMonth,
            $format->id,
            $rating,
            $pokemon->id,
            $languageId,
        );
        foreach ($teammates as $teammate) {
            $this->teammates[] = $teammate->toArray($formatter);
        }

        $counters = $this->counterRepository->getByMonth(
            $thisMonth,
            $format->id,
            $rating,
            $pokemon->id,
            $languageId,
        );
        foreach ($counters as $counter) {
            $this->counters[] = $counter->toArray($formatter);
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
