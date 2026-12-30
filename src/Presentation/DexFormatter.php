<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Domain\Versions\DexVersion;
use Jp\Dex\Domain\Versions\DexVersionGroup;
use Jp\Dex\Domain\Versions\VersionGroup;

final readonly class DexFormatter
{
    /**
     * Transform an array of generation objects into a renderable data array.
     * This will most commonly be used for the version group control.
     *
     * @param VersionGroup[] $versionGroups
     */
    public function formatVersionGroups(array $versionGroups): array
    {
        $g = [];

        foreach ($versionGroups as $versionGroup) {
            $g[] = [
                'identifier' => $versionGroup->identifier,
                'name' => $versionGroup->abbreviation,
            ];
        }

        return $g;
    }

    /**
     * Transform an array of version group objects into a renderable data array.
     *
     * @param DexVersionGroup[] $versionGroups
     */
    public function formatDexVersionGroups(array $versionGroups): array
    {
        $vg = [];

        foreach ($versionGroups as $versionGroup) {
            $vg[] = $this->formatDexVersionGroup($versionGroup);
        }

        return $vg;
    }

    /**
     * Transform an array of version group objects into a renderable data array.
     */
    public function formatDexVersionGroup(DexVersionGroup $versionGroup): array
    {
        return [
            'identifier' => $versionGroup->identifier,
            'generationId' => $versionGroup->generationId->value,
            'name' => $versionGroup->name,
            'versions' => $this->formatDexVersions($versionGroup->versions),
        ];
    }

    /**
     * Transform an array of version group objects into a renderable data array.
     *
     * @param DexVersion[] $versions
     */
    private function formatDexVersions(array $versions): array
    {
        $v = [];

        foreach ($versions as $version) {
            $v[] = $this->formatDexVersion($version);
        }

        return $v;
    }

    /**
     * Transform an array of version group objects into a renderable data array.
     */
    private function formatDexVersion(DexVersion $version): array
    {
        return [
            'abbreviation' => $version->abbreviation,
        ];
    }
}
