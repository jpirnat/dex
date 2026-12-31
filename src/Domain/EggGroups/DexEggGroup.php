<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\EggGroups;

final class DexEggGroup
{
    public function __construct(
        private(set) readonly string $identifier,
        private(set) readonly string $name,
    ) {}

    public array $toArray {
        get => [
            'identifier' => $this->identifier,
            'name' => $this->name,
        ];
    }

    /**
     * @param self[] $eggGroups
     */
    public static function toArray(array $eggGroups): array
    {
        $e = [];

        foreach ($eggGroups as $eggGroup) {
            $e[] = $eggGroup->toArray;
        }

        return $e;
    }
}
