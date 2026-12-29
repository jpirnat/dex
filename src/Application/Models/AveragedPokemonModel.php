<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use DateTimeImmutable;
use Jp\Dex\Application\Models\BattleDataPokemon\PokemonModel;
use Jp\Dex\Application\Models\StatsAveragedPokemon\AbilityModel;
use Jp\Dex\Application\Models\StatsAveragedPokemon\ItemModel;
use Jp\Dex\Application\Models\StatsAveragedPokemon\MoveModel;
use Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface;
use Jp\Dex\Domain\Formats\Format;
use Jp\Dex\Domain\Formats\FormatNotFoundException;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\Pokemon;
use Jp\Dex\Domain\Pokemon\PokemonNotFoundException;
use Jp\Dex\Domain\Pokemon\PokemonRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroup;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class AveragedPokemonModel
{
    private(set) string $start;
    private(set) string $end;
    private(set) Format $format;
    private(set) int $rating;
    private(set) Pokemon $pokemon;
    private(set) LanguageId $languageId;

    /** @var int[] $ratings */
    private(set) array $ratings = [];

    private(set) VersionGroup $versionGroup;

    private(set) array $abilities = [];
    private(set) array $items = [];
    private(set) array $moves = [];


    public function __construct(
        private readonly FormatRepositoryInterface $formatRepository,
        private readonly PokemonRepositoryInterface $pokemonRepository,
        private readonly RatingQueriesInterface $ratingQueries,
        private readonly VersionGroupRepositoryInterface $versionGroupRepository,
        private(set) readonly PokemonModel $pokemonModel,
        private readonly AbilityModel $abilityModel,
        private readonly ItemModel $itemModel,
        private readonly MoveModel $moveModel,
    ) {}


    /**
     * Set individual Pokémon usage data averaged over multiple months.
     */
    public function setData(
        string $start,
        string $end,
        string $formatIdentifier,
        int $rating,
        string $pokemonIdentifier,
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
        try {
            $this->format = $this->formatRepository->getByIdentifier(
                $formatIdentifier,
                $languageId,
            );
        } catch (FormatNotFoundException) {
            return;
        }

        // Get the Pokémon.
        try {
            $this->pokemon = $this->pokemonRepository->getByIdentifier($pokemonIdentifier);
        } catch (PokemonNotFoundException) {
            return;
        }

        // Get the ratings for these months.
        $this->ratings = $this->ratingQueries->getByMonthsAndFormat(
            $start,
            $end,
            $this->format->id,
        );

        // Get Pokémon data.
        $this->pokemonModel->setData(
            $this->format->versionGroupId,
            $this->pokemon->id,
            $languageId,
        );

        // Get the format's version group and generation.
        $this->versionGroup = $this->versionGroupRepository->getById($this->format->versionGroupId);

        // Get ability data.
        $this->abilities = $this->abilityModel->setData(
            $start,
            $end,
            $this->format->id,
            $rating,
            $this->pokemon->id,
            $languageId,
        );

        // Get item data.
        $this->items = $this->itemModel->setData(
            $start,
            $end,
            $this->format->id,
            $rating,
            $this->pokemon->id,
            $languageId,
        );

        // Get move data.
        $this->moves = $this->moveModel->setData(
            $start,
            $end,
            $this->format->id,
            $rating,
            $this->pokemon->id,
            $languageId,
        );
    }
}
