<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\BattleDataPokemon;

use DateTimeImmutable;
use Jp\Dex\Domain\Calculators\StatCalculator;
use Jp\Dex\Domain\Formats\Format;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\ExpandedDexPokemon;
use Jp\Dex\Domain\Pokemon\PokemonId;
use Jp\Dex\Domain\Spreads\BattleDataPokemonSpreadRepositoryInterface;
use Jp\Dex\Domain\Stats\StatId;
use Jp\Dex\Domain\Stats\StatRepositoryInterface;
use Jp\Dex\Domain\Stats\StatValue;
use Jp\Dex\Domain\Stats\StatValueContainer;
use Jp\Dex\Presentation\IntlFormatter;

final readonly class SpreadModel
{
    public function __construct(
        private BattleDataPokemonSpreadRepositoryInterface $spreadRepository,
        private StatRepositoryInterface $statRepository,
        private StatCalculator $statCalculator,
    ) {}

    /**
     * Get spread data for the battle data Pokémon page.
     */
    public function getSpreads(
        DateTimeImmutable $month,
        Format $format,
        int $rating,
        PokemonId $pokemonId,
        ExpandedDexPokemon $pokemon,
        LanguageId $languageId,
        IntlFormatter $formatter,
    ): array {
        $generationId = $format->generationId;

        $stats = $this->statRepository->getByVersionGroup(
            $format->versionGroupId,
        );

        // Get stat Pokémon spreads.
        $spreads = $this->spreadRepository->getByMonth(
            $month,
            $format->id,
            $rating,
            $pokemonId,
            $languageId,
        );

        // Convert the base stats data structure for use in the stat calculator.
        $baseStats = new StatValueContainer();
        foreach ($stats as $stat) {
            $baseStats->add(new StatValue(
                $stat->id,
                $pokemon->baseStats[$stat->identifier]
            ));
        }

        $attack = new StatId(StatId::ATTACK);
        $speed = new StatId(StatId::SPEED);

        // Calculate the Pokémon's stats for each spread.
        $returnSpreads = [];
        foreach ($spreads as $spread) {
            $evSpread = $spread->evs;
            $increasedStatId = $spread->increasedStatId;
            $decreasedStatId = $spread->decreasedStatId;

            // Assume the Pokémon has perfect IVs.
            $ivSpread = new StatValueContainer();
            $perfectIv = $this->statCalculator->getPerfectIv($generationId);
            foreach ($stats as $stat) {
                $ivSpread->add(new StatValue($stat->id, $perfectIv));
            }
            // If it's a minus Attack nature with 0 Attack EVs, assume 0 IV.
            if ($decreasedStatId?->value === StatId::ATTACK && !$evSpread->get($attack)->value) {
                $ivSpread->add(new StatValue($attack, 0));
            }
            // If it's a minus Speed nature with 0 Speed EVs, assume 0 IV.
            if ($decreasedStatId?->value === StatId::SPEED && !$evSpread->get($speed)->value) {
                $ivSpread->add(new StatValue($speed, 0));
            }

            // Get this spread's calculated stats.
            if ($generationId->value === 1 || $generationId->value === 2) {
                // Pokémon Showdown simplifies the stat formula for gens 1 and 2.
                // The real formula takes the square root of the EV. So, we need
                // to give the formula the square of the EV from Showdown.
                $evSpread = new StatValueContainer();
                $calcEvSpread = new StatValueContainer();
                foreach ($stats as $stat) {
                    // For Special, use what was imported as Special Attack.
                    $actingStatId = $stat->id->value !== StatId::SPECIAL
                        ? $stat->id
                        : new StatId(StatId::SPECIAL_ATTACK);
                    $value = $spread->evs->get($actingStatId)->value;

                    $evSpread->add(new StatValue($stat->id, $value));
                    $calcEvSpread->add(new StatValue($stat->id, $value ** 2));
                }

                $statSpread = $this->statCalculator->all1(
                    $generationId,
                    $baseStats,
                    $ivSpread,
                    $calcEvSpread,
                    $format->level,
                );
            } else {
                $statSpread = $this->statCalculator->all3(
                    $baseStats,
                    $ivSpread,
                    $evSpread,
                    $format->level,
                    $increasedStatId,
                    $decreasedStatId,
                );
            }

            // Convert stat arrays to stat objects.
            $increasedStatId = $increasedStatId?->value;
            $decreasedStatId = $decreasedStatId?->value;
            $increasedStat = $stats[$increasedStatId]?->identifier ?? null;
            $decreasedStat = $stats[$decreasedStatId]?->identifier ?? null;

            $evs = [];
            $finalStats = [];
            foreach ($stats as $stat) {
                $identifier = $stat->identifier;
                $evs[$identifier] = $evSpread->get($stat->id)->value;
                $finalStats[$identifier] = $statSpread->get($stat->id)->value;
            }

            $returnSpreads[] = [
                'nature' => $spread->natureName,
                'increasedStat' => $increasedStat,
                'decreasedStat' => $decreasedStat,
                'evs' => $evs,
                'percent' => $formatter->formatPercent($spread->percent),
                'stats' => $finalStats,
            ];
        }

        return $returnSpreads;
    }
}
