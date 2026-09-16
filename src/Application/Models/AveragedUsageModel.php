<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use DateTimeImmutable;
use Jp\Dex\Domain\BattleData\Leads\Averaged\LeadsRatedAveragedPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Usage\Averaged\MonthsCounter;
use Jp\Dex\Domain\BattleData\Usage\Averaged\UsageAveragedPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Usage\Averaged\UsageRatedAveragedPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface;
use Jp\Dex\Domain\Formats\Format;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\DexPokemonRepositoryInterface;
use Jp\Dex\Domain\Usage\AveragedUsagePokemon;

final class AveragedUsageModel
{
    private(set) string $start;
    private(set) string $end;
    private(set) Format $format;
    private(set) int $rating;
    private(set) LanguageId $languageId;

    /** @var int[] $ratings */
    private(set) array $ratings = [];

    private(set) bool $showLeadsLink;

    /** @var AveragedUsagePokemon[] $pokemon */
    private(set) array $pokemon = [];


    public function __construct(
        private readonly FormatRepositoryInterface $formatRepository,
        private readonly RatingQueriesInterface $ratingQueries,
        private readonly UsageAveragedPokemonRepositoryInterface $usageAveragedPokemonRepository,
        private readonly UsageRatedAveragedPokemonRepositoryInterface $usageRatedAveragedPokemonRepository,
        private readonly LeadsRatedAveragedPokemonRepositoryInterface $leadsRatedAveragedPokemonRepository,
        private readonly DexPokemonRepositoryInterface $dexPokemonRepository,
        private readonly MonthsCounter $monthsCounter,
    ) {}


    /**
     * Get usage data averaged over multiple months.
     */
    public function setData(
        string $start,
        string $end,
        string $formatIdentifier,
        int $rating,
        LanguageId $languageId,
    ): void {
        $this->start = $start;
        $this->end = $end;
        $this->rating = $rating;
        $this->languageId = $languageId;

        // Get the start month and end month.
        $start = new DateTimeImmutable("$start-01");
        $end = new DateTimeImmutable("$end-01");

        // Get the format.
        $this->format = $this->formatRepository->getByIdentifier(
            $formatIdentifier,
            $languageId,
        );

        // Get the ratings for these months.
        $this->ratings = $this->ratingQueries->getByMonthsAndFormat(
            $start,
            $end,
            $this->format->id,
        );

        // Does leads rated data exist for these months?
        $this->showLeadsLink = $this->leadsRatedAveragedPokemonRepository->hasAny(
            $start,
            $end,
            $this->format->id,
            $rating,
        );

        // Get usage Pokémon records for these months.
        $usageAveragedPokemons = $this->usageAveragedPokemonRepository->getByMonthsAndFormat(
            $start,
            $end,
            $this->format->id,
        );

        // Get usage rated Pokémon records for these months.
        $usageRatedAveragedPokemons = $this->usageRatedAveragedPokemonRepository->getByMonthsAndFormatAndRating(
            $start,
            $end,
            $this->format->id,
            $rating,
        );

        // Get each Pokémon's count of months with moveset data (to determine
        // whether the moveset link should be shown).
        $monthCounts = $this->monthsCounter->countMovesetMonthsAll(
            $start,
            $end,
            $this->format->id,
            $rating,
        );

        // Get each usage record's data.
        foreach ($usageRatedAveragedPokemons as $usageRatedAveragedPokemon) {
            $dexPokemon = $this->dexPokemonRepository->getById(
                $this->format->versionGroupId,
                $usageRatedAveragedPokemon->pokemonId,
                $languageId,
            );

            $pokemonId = $usageRatedAveragedPokemon->pokemonId;

            // Get this Pokémon's number of months of moveset data.
            $numberOfMonths = $monthCounts[$pokemonId->value] ?? 0;

            // Get this Pokémon's non-rated usage record for these months.
            $usageAveragedPokemon = $usageAveragedPokemons[$pokemonId->value];

            $this->pokemon[] = new AveragedUsagePokemon(
                $usageRatedAveragedPokemon->rank,
                $dexPokemon->icon,
                $numberOfMonths,
                $dexPokemon->identifier,
                $dexPokemon->name,
                $usageRatedAveragedPokemon->usagePercent,
                $usageAveragedPokemon->raw,
                $usageAveragedPokemon->rawPercent,
                $usageAveragedPokemon->real,
                $usageAveragedPokemon->realPercent,
            );
        }
    }
}
