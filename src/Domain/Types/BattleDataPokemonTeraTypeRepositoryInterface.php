<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Types;

use DateTimeInterface;
use Jp\Dex\Domain\Formats\FormatId;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\PokemonId;

interface BattleDataPokemonTeraTypeRepositoryInterface
{
    /**
     * Get battle data Pokémon Tera types by month, format, rating, and Pokémon.
     *
     * @return BattleDataPokemonTeraType[] Ordered by percent descending.
     */
    public function getByMonth(
        DateTimeInterface $month,
        ?DateTimeInterface $prevMonth,
        FormatId $formatId,
        int $rating,
        PokemonId $pokemonId,
        LanguageId $languageId,
    ): array;
}
