<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Moves;

use Jp\Dex\Domain\Categories\DexCategory;
use Jp\Dex\Domain\Moves\Targets\TargetId;
use Jp\Dex\Domain\Types\DexType;
use Jp\Dex\Domain\Versions\VersionGroupId;
use Jp\Dex\Presentation\IntlFormatter;

final readonly class BattleDataPokemonMove
{
    public function __construct(
        private(set) string $identifier,
        private(set) string $name,
        private(set) float $percent,
        private(set) float $change,
        private(set) DexType $type,
        private(set) DexCategory $category,
        private(set) int $pp,
        private(set) int $power,
        private(set) int $accuracy,
        private(set) int $priority,
        private(set) TargetId $targetId,
    ) {}

    public function toArray(IntlFormatter $formatter, VersionGroupId $versionGroupId): array
    {
        return [
            'identifier' => $this->identifier,
            'name' => $this->name,
            'percent' => $this->percent,
            'percentText' => $formatter->formatPercent($this->percent),
            'change' => $this->change,
            'changeText' => $formatter->formatChange($this->change),
            'type' => $this->type->toArray,
            'category' => $this->category->toArray,
            'pp' => $this->pp * ($versionGroupId->value !== VersionGroupId::CHAMPIONS ? 1.6 : 1),
            'power' => $this->power,
            'accuracy' => $this->accuracy,
            'priority' => $this->priority,
            'hitsMultiplePokemon' => $this->targetId->hitsMultiplePokemon,
        ];
    }
}
