<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\BattleDataAveragedPokemon;

use DateTimeImmutable;
use Jp\Dex\Domain\Abilities\DexAbilityNotFoundException;
use Jp\Dex\Domain\Abilities\DexAbilityRepositoryInterface;
use Jp\Dex\Domain\BattleData\Moveset\Averaged\MovesetRatedAveragedAbilityRepositoryInterface;
use Jp\Dex\Domain\Formats\Format;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\PokemonId;
use Jp\Dex\Presentation\IntlFormatter;

final readonly class AbilityModel
{
    public function __construct(
        private MovesetRatedAveragedAbilityRepositoryInterface $movesetRatedAveragedAbilityRepository,
        private DexAbilityRepositoryInterface $dexAbilityRepository,
    ) {}

    /**
     * Set individual Pokémon ability data averaged over multiple months.
     */
    public function setData(
        DateTimeImmutable $start,
        DateTimeImmutable $end,
        Format $format,
        int $rating,
        PokemonId $pokemonId,
        LanguageId $languageId,
        IntlFormatter $formatter,
    ): array {
        // Get moveset rated averaged ability records for these months.
        $movesetRatedAveragedAbilities = $this->movesetRatedAveragedAbilityRepository->getByMonthsAndFormatAndRatingAndPokemon(
            $start,
            $end,
            $format->id,
            $rating,
            $pokemonId,
        );

        $abilities = [];

        // Get each ability's data.
        foreach ($movesetRatedAveragedAbilities as $movesetRatedAveragedAbility) {
            $abilityId = $movesetRatedAveragedAbility->abilityId;

            try {
                $ability = $this->dexAbilityRepository->getById(
                    $format->versionGroupId,
                    $abilityId,
                    $languageId,
                );
            } catch (DexAbilityNotFoundException) {
                continue; // This shouldn't happen.
            }

            $abilities[] = [
                'identifier' => $ability['identifier'],
                'name' => $ability['name'],
                'percent' => $movesetRatedAveragedAbility->percent,
                'percentText' => $formatter->formatPercent($movesetRatedAveragedAbility->percent),
            ];
        }

        usort($abilities, function (array $a, array $b): int {
            return $b['percent'] <=> $a['percent'];
        });

        return $abilities;
    }
}
