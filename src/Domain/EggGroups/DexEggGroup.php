<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\EggGroups;

final class DexEggGroup
{
    public function __construct(
        private(set) readonly string $identifier,
        private(set) readonly string $name,
    ) {}

    public array $asArray {
        get => [
            'identifier' => $this->identifier,
            'name' => $this->name,
        ];
    }

    /**
     * @param self[] $eggGroups
     */
    public static function asArray(array $eggGroups): array
    {
        $e = [];

        foreach ($eggGroups as $eggGroup) {
            $e[] = $eggGroup->asArray;
        }

        return $e;
    }
}
