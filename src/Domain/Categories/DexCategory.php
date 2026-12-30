<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Categories;

final class DexCategory
{
    public function __construct(
        private(set) readonly string $identifier,
        private(set) readonly string $icon,
        private(set) readonly string $name,
    ) {}

    public array $asArray {
        get => [
            'identifier' => $this->identifier,
            'icon' => $this->icon,
            'name' => $this->name,
        ];
    }

    /**
     * @param self[] $categories
     */
    public static function asArray(array $categories): array
    {
        $c = [];

        foreach ($categories as $category) {
            $c[] = $category->asArray;
        }

        return $c;
    }
}
