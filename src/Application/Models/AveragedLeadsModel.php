<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use DateTimeImmutable;
use Jp\Dex\Domain\BattleData\Leads\Averaged\LeadsAveragedPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Leads\Averaged\LeadsRatedAveragedPokemonRepositoryInterface;
use Jp\Dex\Domain\BattleData\Usage\Averaged\MonthsCounter;
use Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface;
use Jp\Dex\Domain\Formats\FormatNotFoundException;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Leads\AveragedLeadsPokemon;
use Jp\Dex\Domain\Pokemon\DexPokemonRepositoryInterface;
use Jp\Dex\Domain\Pokemon\PokemonNotFoundException;
use Jp\Dex\Presentation\IntlFormatterFactory;
use Jp\Dex\Presentation\MonthControlFormatter;

final class AveragedLeadsModel
{
    private(set) string $redirect = '';

    private(set) string $title = '';
    private(set) array $format = [];
    private(set) array $breadcrumbs = [];
    /** @var int[] $ratings */
    private(set) array $ratings = [];
    private(set) int $rating = 0;
    private(set) array $startMonth = [];
    private(set) array $endMonth = [];
    private(set) array $pokemons = [];

    public function __construct(
        private readonly FormatRepositoryInterface $formatRepository,
        private readonly IntlFormatterFactory $formatterFactory,
        private readonly MonthControlFormatter $monthFormatter,
        private readonly RatingQueriesInterface $ratingQueries,
        private readonly LeadsAveragedPokemonRepositoryInterface $leadsAveragedPokemonRepository,
        private readonly LeadsRatedAveragedPokemonRepositoryInterface $leadsRatedAveragedPokemonRepository,
        private readonly DexPokemonRepositoryInterface $dexPokemonRepository,
        private readonly MonthsCounter $monthsCounter,
    ) {}

    /**
     * Get leads data averaged over multiple months.
     */
    public function setData(
        string $start,
        string $end,
        string $formatIdentifier,
        int $rating,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = '';
        $this->format = [];
        $this->breadcrumbs = [];
        $this->ratings = [];
        $this->rating = 0;
        $this->startMonth = [];
        $this->endMonth = [];
        $this->pokemons = [];

        try {
            $format = $this->formatRepository->getByIdentifier(
                $formatIdentifier,
                $languageId,
            );
        } catch (FormatNotFoundException) {
            $this->redirect = '/battle-data';
            return;
        }

        // Get the start month and end month.
        $startMonth = new DateTimeImmutable("$start-01");
        $endMonth = new DateTimeImmutable("$end-01");

        $formatter = $this->formatterFactory->createFor($languageId);
        $this->startMonth = $this->monthFormatter->format($startMonth, $formatter);
        $this->endMonth = $this->monthFormatter->format($endMonth,   $formatter);

        $this->title = 'Porydex - Battle Data - ' . $this->startMonth['name']
            . ' through ' . $this->endMonth['name'] . ' ' . $format->name
            . ' - Leads';

        $this->format = [
            'identifier' => $format->identifier,
            'name' => $format->name,
        ];

        $this->breadcrumbs = [[
            'url' => '/battle-data',
            'text' => 'Battle Data',
        ], [
            'text' => 'Formats',
        ], [
            'url' => "/battle-data/$start-to-$end/$format->identifier/$rating",
            'text' => $format->name,
        ], [
            'text' => 'Leads',
        ]];

        // Get the ratings for these months.
        $this->ratings = $this->ratingQueries->getByMonthsAndFormat(
            $startMonth,
            $endMonth,
            $format->id,
        );
        $this->rating = $rating;

        // Get leads Pokémon records for these months.
        $leadsAveragedPokemons = $this->leadsAveragedPokemonRepository->getByMonthsAndFormat(
            $startMonth,
            $endMonth,
            $format->id,
        );

        // Get leads rated Pokémon records for these months.
        $leadsRatedAveragedPokemons = $this->leadsRatedAveragedPokemonRepository->getByMonthsAndFormatAndRating(
            $startMonth,
            $endMonth,
            $format->id,
            $rating,
        );

        // Get each Pokémon's count of months with moveset data (to determine
        // whether the moveset link should be shown).
        $monthCounts = $this->monthsCounter->countMovesetMonthsAll(
            $startMonth,
            $endMonth,
            $format->id,
            $rating,
        );

        // Get each leads record's data.
        foreach ($leadsRatedAveragedPokemons as $leadsRatedAveragedPokemon) {
            try {
                $dexPokemon = $this->dexPokemonRepository->getById(
                    $format->versionGroupId,
                    $leadsRatedAveragedPokemon->pokemonId,
                    $languageId,
                );
            } catch (PokemonNotFoundException) {
                continue; // This shouldn't happen.
            }

            $pokemonId = $leadsRatedAveragedPokemon->pokemonId;

            // Get this Pokémon's number of months of moveset data.
            $numberOfMonths = $monthCounts[$pokemonId->value] ?? 0;

            // Get this Pokémon's non-rated usage record for these months.
            $leadsAveragedPokemon = $leadsAveragedPokemons[$pokemonId->value];

            $pokemon = new AveragedLeadsPokemon(
                $leadsRatedAveragedPokemon->rank,
                $dexPokemon->icon,
                $numberOfMonths,
                $dexPokemon->identifier,
                $dexPokemon->name,
                $leadsRatedAveragedPokemon->usagePercent,
                $leadsAveragedPokemon->raw,
                $leadsAveragedPokemon->rawPercent,
            );

            $this->pokemons[] = $pokemon->toArray($formatter);
        }
    }
}
