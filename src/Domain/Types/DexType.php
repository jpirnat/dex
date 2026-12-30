<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Types;

final class DexType
{
    public function __construct(
        private(set) readonly string $identifier,
        private(set) readonly string $name,
        private(set) readonly string $icon,
    ) {}

    public array $asArray {
        get => [
            'identifier' => $this->identifier,
            'name' => $this->name,
            'icon' => $this->icon,
        ];
    }

    /**
     * @param self[] $types
     */
    public static function asArray(array $types): array
    {
        $t = [];

        foreach ($types as $type) {
            $t[] = $type->asArray;
        }

        return $t;
    }
}
