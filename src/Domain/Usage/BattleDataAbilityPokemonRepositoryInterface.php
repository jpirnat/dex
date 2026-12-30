<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Usage;

use DateTimeInterface;
use Jp\Dex\Domain\Abilities\AbilityId;
use Jp\Dex\Domain\Formats\FormatId;
use Jp\Dex\Domain\Languages\LanguageId;

interface BattleDataAbilityPokemonRepositoryInterface
{
    /**
     * Get battle data ability Pokémon by month, format, rating, and ability.
     *
     * @return BattleDataAbilityPokemon[] Ordered by usage percent descending.
     */
    public function getByMonth(
        DateTimeInterface $month,
        ?DateTimeInterface $prevMonth,
        FormatId $formatId,
        int $rating,
        AbilityId $abilityId,
        LanguageId $languageId,
    ): array;
}
