<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Moves;

use DateTimeInterface;
use Jp\Dex\Domain\Formats\FormatId;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\PokemonId;
use Jp\Dex\Domain\Versions\VersionGroupId;

interface BattleDataPokemonMoveRepositoryInterface
{
    /**
     * Get battle data Pokémon moves by month, format, rating, and Pokémon.
     *
     * @return BattleDataPokemonMove[] Ordered by percent descending.
     */
    public function getByMonth(
        DateTimeInterface $month,
        ?DateTimeInterface $prevMonth,
        FormatId $formatId,
        int $rating,
        PokemonId $pokemonId,
        VersionGroupId $versionGroupId,
        LanguageId $languageId,
    ): array;
}
