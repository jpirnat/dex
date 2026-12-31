<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Abilities;

use Jp\Dex\Domain\Abilities\Flags\AbilityFlagId;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Versions\VersionGroupId;

interface DexAbilityRepositoryInterface
{
    /**
     * Get a dex ability by its id.
     * This method is used to get data for the dex ability page.
     *
     * @throws DexAbilityNotFoundException if this dex ability doesn't exist.
     */
    public function getById(
        VersionGroupId $versionGroupId,
        AbilityId $abilityId,
        LanguageId $languageId,
    ): array;

    /**
     * Get the dex abilities available in this version group.
     * This method is used to get data for the dex abilities page.
     *
     * @return array Ordered by ability name.
     */
    public function getByVersionGroup(
        VersionGroupId $versionGroupId,
        LanguageId $languageId,
    ): array;

    /**
     * Get the dex abilities with this ability flag.
     * This method is used to get data for the dex ability flag page.
     *
     * @return array Ordered by ability name.
     */
    public function getByVgAndFlag(
        VersionGroupId $versionGroupId,
        AbilityFlagId $flagId,
        LanguageId $languageId,
    ): array;
}
