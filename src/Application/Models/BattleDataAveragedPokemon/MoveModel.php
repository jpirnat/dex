<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\BattleDataAveragedPokemon;

use DateTimeImmutable;
use Jp\Dex\Domain\BattleData\Moveset\Averaged\MovesetRatedAveragedMoveRepositoryInterface;
use Jp\Dex\Domain\Formats\Format;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\DexMoveNotFoundException;
use Jp\Dex\Domain\Moves\DexMoveRepositoryInterface;
use Jp\Dex\Domain\Pokemon\PokemonId;
use Jp\Dex\Presentation\IntlFormatter;

final readonly class MoveModel
{
    public function __construct(
        private MovesetRatedAveragedMoveRepositoryInterface $movesetRatedAveragedMoveRepository,
        private DexMoveRepositoryInterface $dexMoveRepository,
    ) {}

    /**
     * Set individual Pokémon move data averaged over multiple months.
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
        // Get moveset rated averaged move records for these months.
        $movesetRatedAveragedMoves = $this->movesetRatedAveragedMoveRepository->getByMonthsAndFormatAndRatingAndPokemon(
            $start,
            $end,
            $format->id,
            $rating,
            $pokemonId,
        );

        $moves = [];

        // Get each move's data.
        foreach ($movesetRatedAveragedMoves as $movesetRatedAveragedMove) {
            $moveId = $movesetRatedAveragedMove->moveId;

            try {
                $move = $this->dexMoveRepository->getById(
                    $format->versionGroupId,
                    $moveId,
                    $languageId,
                );
            } catch (DexMoveNotFoundException) {
                continue; // This shouldn't happen.
            }

            $moves[] = [
                'identifier' => $move->identifier,
                'name' => $move->name,
                'percent' => $movesetRatedAveragedMove->percent,
                'percentText' => $formatter->formatPercent($movesetRatedAveragedMove->percent),
            ];
        }

        usort($moves, function (array $a, array $b): int {
            return $b['percent'] <=> $a['percent'];
        });

        return $moves;
    }
}
