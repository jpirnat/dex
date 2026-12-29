<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\BattleDataPokemon;

use DateTimeImmutable;
use DateTimeInterface;
use Jp\Dex\Application\Models\DateModel;
use Jp\Dex\Domain\Abilities\BattleDataPokemonAbility;
use Jp\Dex\Domain\Abilities\BattleDataPokemonAbilityRepositoryInterface;
use Jp\Dex\Domain\BattleData\Moveset\MovesetPokemon;
use Jp\Dex\Domain\BattleData\Moveset\MovesetPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Moveset\MovesetRatedPokemon;
use Jp\Dex\Domain\BattleData\Moveset\MovesetRatedPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface;
use Jp\Dex\Domain\BattleData\Usage\UsageRatedQueriesInterface;
use Jp\Dex\Domain\Counters\BattleDataPokemonCounter;
use Jp\Dex\Domain\Counters\BattleDataPokemonCounterRepositoryInterface;
use Jp\Dex\Domain\Formats\Format;
use Jp\Dex\Domain\Formats\FormatNotFoundException;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Items\BattleDataPokemonItem;
use Jp\Dex\Domain\Items\BattleDataPokemonItemRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\BattleDataPokemonMove;
use Jp\Dex\Domain\Moves\BattleDataPokemonMoveRepositoryInterface;
use Jp\Dex\Domain\Pokemon\Pokemon;
use Jp\Dex\Domain\Pokemon\PokemonNotFoundException;
use Jp\Dex\Domain\Pokemon\PokemonRepositoryInterface;
use Jp\Dex\Domain\Teammates\BattleDataPokemonTeammate;
use Jp\Dex\Domain\Teammates\BattleDataPokemonTeammateRepositoryInterface;
use Jp\Dex\Domain\Types\BattleDataPokemonTeraType;
use Jp\Dex\Domain\Types\BattleDataPokemonTeraTypeRepositoryInterface;
use Jp\Dex\Domain\Usage\BattleDataUsagePokemonRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroup;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class BattleDataPokemonModel
{
    private(set) string $month;
    private(set) Format $format;
    private(set) int $rating;
    private(set) Pokemon $pokemon;
    private(set) LanguageId $languageId;

    /** @var int[] $ratings */
    private(set) array $ratings = [];

    private(set) ?array $prevRank = null;
    private(set) ?array $thisRank = null;
    private(set) ?array $nextRank = null;

    private(set) ?MovesetPokemon $movesetPokemon;
    private(set) ?MovesetRatedPokemon $movesetRatedPokemon;
    private(set) VersionGroup $versionGroup;

    /** @var BattleDataPokemonAbility[] $abilities */
    private(set) array $abilities = [];

    /** @var BattleDataPokemonItem[] $items */
    private(set) array $items = [];

    /** @var BattleDataPokemonMove[] $moves */
    private(set) array $moves = [];

    /** @var BattleDataPokemonTeraType[] $teraTypes */
    private(set) array $teraTypes = [];

    /** @var BattleDataPokemonTeammate[] $teammates */
    private(set) array $teammates = [];

    /** @var BattleDataPokemonCounter[] $counters */
    private(set) array $counters = [];

    /** @var DateTimeInterface[] $months */
    private(set) array $months = [];


    public function __construct(
        private(set) readonly DateModel $dateModel,
        private readonly FormatRepositoryInterface $formatRepository,
        private readonly PokemonRepositoryInterface $pokemonRepository,
        private readonly RatingQueriesInterface $ratingQueries,
        private readonly BattleDataUsagePokemonRepositoryInterface $battleDataUsagePokemonRepository,
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly MovesetPokemonRepositoryInterface $movesetPokemonRepository,
        private readonly MovesetRatedPokemonRepositoryInterface $movesetRatedPokemonRepository,
        private(set) readonly PokemonModel $pokemonModel,
        private readonly BattleDataPokemonAbilityRepositoryInterface $abilityRepository,
        private readonly BattleDataPokemonItemRepositoryInterface $itemRepository,
        private(set) readonly SpreadModel $spreadModel,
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
        $this->month = $month;
        $this->rating = $rating;
        $this->languageId = $languageId;

        // Get the format.
        try {
            $this->format = $this->formatRepository->getByIdentifier(
                $formatIdentifier,
                $languageId,
            );
        } catch (FormatNotFoundException) {
            return;
        }

        // Get the previous month and the next month.
        $this->dateModel->setMonthAndFormat($month, $this->format->id);
        $thisMonth = $this->dateModel->thisMonth;
        $prevMonth = $this->dateModel->prevMonth;

        // Get the Pokémon.
        try {
            $this->pokemon = $this->pokemonRepository->getByIdentifier($pokemonIdentifier);
        } catch (PokemonNotFoundException) {
            return;
        }

        // Get the ratings for this month.
        $this->ratings = $this->ratingQueries->getByMonthAndFormat(
            $thisMonth,
            $this->format->id,
        );

        // Get the previous and next ranked Pokémon.
        $this->thisRank = $this->battleDataUsagePokemonRepository->getByPokemon(
            $thisMonth,
            $this->format->id,
            $rating,
            $this->pokemon->id,
            $languageId,
        );
        $this->prevRank = $this->battleDataUsagePokemonRepository->getByRank(
            $thisMonth,
            $this->format->id,
            $rating,
            $this->thisRank['rank'] - 1,
            $languageId,
        );
        $this->nextRank = $this->battleDataUsagePokemonRepository->getByRank(
            $thisMonth,
            $this->format->id,
            $rating,
            $this->thisRank['rank'] + 1,
            $languageId,
        );


        // Get Pokémon data.
        $this->pokemonModel->setData(
            $this->format->versionGroupId,
            $this->pokemon->id,
            $languageId,
        );

        // Get the format's version group.
        $this->versionGroup = $this->vgRepository->getById($this->format->versionGroupId);

        // Get the moveset Pokémon record.
        $this->movesetPokemon = $this->movesetPokemonRepository->getByMonthAndFormatAndPokemon(
            $thisMonth,
            $this->format->id,
            $this->pokemon->id,
        );

        // Get moveset rated Pokémon record.
        $this->movesetRatedPokemon = $this->movesetRatedPokemonRepository->getByMonthAndFormatAndRatingAndPokemon(
            $thisMonth,
            $this->format->id,
            $rating,
            $this->pokemon->id,
        );

        // Get ability data.
        $this->abilities = $this->abilityRepository->getByMonth(
            $thisMonth,
            $prevMonth,
            $this->format->id,
            $rating,
            $this->pokemon->id,
            $languageId,
        );

        // Get item data.
        $this->items = $this->itemRepository->getByMonth(
            $thisMonth,
            $prevMonth,
            $this->format->id,
            $rating,
            $this->pokemon->id,
            $this->format->versionGroupId,
            $languageId,
        );

        // Get spread data.
        $this->spreadModel->setData(
            DateTimeImmutable::createFromInterface($thisMonth),
            $this->format,
            $rating,
            $this->pokemon->id,
            $languageId,
        );

        // Get move data.
        $this->moves = $this->moveRepository->getByMonth(
            $thisMonth,
            $prevMonth,
            $this->format->id,
            $rating,
            $this->pokemon->id,
            $this->format->versionGroupId,
            $languageId,
        );

        // Get Tera type data.
        if ($this->format->versionGroupId->hasTeraTypes()) {
            $this->teraTypes = $this->teraTypeRepository->getByMonth(
                $thisMonth,
                $prevMonth,
                $this->format->id,
                $rating,
                $this->pokemon->id,
                $languageId,
            );
        }

        // Get teammate data.
        $this->teammates = $this->teammateRepository->getByMonth(
            $thisMonth,
            $this->format->id,
            $rating,
            $this->pokemon->id,
            $languageId,
        );

        // Get counter data.
        $this->counters = $this->counterRepository->getByMonth(
            $thisMonth,
            $this->format->id,
            $rating,
            $this->pokemon->id,
            $languageId,
        );

        $this->months = $this->usageRatedQueries->getMonthsWithData(
            $this->format->id,
            $rating,
        );
    }
}
