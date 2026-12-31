<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\BattleDataAveragedPokemon;

use DateTimeImmutable;
use Jp\Dex\Domain\BattleData\Moveset\Averaged\MovesetRatedAveragedItemRepositoryInterface;
use Jp\Dex\Domain\Formats\Format;
use Jp\Dex\Domain\Items\DexItemNotFoundException;
use Jp\Dex\Domain\Items\DexItemRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\PokemonId;
use Jp\Dex\Presentation\IntlFormatter;

final readonly class ItemModel
{
    public function __construct(
        private MovesetRatedAveragedItemRepositoryInterface $movesetRatedAveragedItemRepository,
        private DexItemRepositoryInterface $dexItemRepository,
    ) {}

    /**
     * Set individual Pokémon item data averaged over multiple months.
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
        // Get moveset rated averaged item records for these months.
        $movesetRatedAveragedItems = $this->movesetRatedAveragedItemRepository->getByMonthsAndFormatAndRatingAndPokemon(
            $start,
            $end,
            $format->id,
            $rating,
            $pokemonId,
        );

        $items = [];

        // Get each item's data.
        foreach ($movesetRatedAveragedItems as $movesetRatedAveragedItem) {
            $itemId = $movesetRatedAveragedItem->itemId;

            try {
                $item = $this->dexItemRepository->getById(
                    $format->versionGroupId,
                    $itemId,
                    $languageId,
                );
            } catch (DexItemNotFoundException) {
                continue; // This shouldn't happen.
            }

            $items[] = [
                'identifier' => $item->identifier,
                'name' => $item->name,
                'percent' => $movesetRatedAveragedItem->percent,
                'percentText' => $formatter->formatPercent($movesetRatedAveragedItem->percent),
            ];
        }

        usort($items, function (array $a, array $b): int {
            return $b['percent'] <=> $a['percent'];
        });

        return $items;
    }
}
