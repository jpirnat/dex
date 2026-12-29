<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Counters;

use DateTimeInterface;
use Jp\Dex\Domain\Formats\FormatId;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\PokemonId;

interface BattleDataPokemonCounterRepositoryInterface
{
    /**
     * Get battle data Pokémon counters by month, format, rating, and Pokémon.
     *
     * @return BattleDataPokemonCounter[] Ordered by score descending.
     */
    public function getByMonth(
        DateTimeInterface $month,
        FormatId $formatId,
        int $rating,
        PokemonId $pokemonId,
        LanguageId $languageId,
    ): array;
}
