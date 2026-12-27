<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Abilities\DexAbilityRepositoryInterface;
use Jp\Dex\Domain\Abilities\Flags\AbilityFlagRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexAbilitiesModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $abilities = [];
    private(set) array $flags = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly DexAbilityRepositoryInterface $dexAbilityRepository,
        private readonly AbilityFlagRepositoryInterface $flagRepository,
    ) {}

    /**
     * Set data for the dex abilities page.
     */
    public function setData(
        string $vgIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->abilities = [];
        $this->flags = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'text' => 'Abilities',
        ]];

        $versionGroups = $this->vgRepository->getWithAbilities();
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
        ];

        $this->abilities = $this->dexAbilityRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );

        $flags = $this->flagRepository->getByVersionGroupPlural(
            $versionGroup->id,
            $languageId,
        );
        foreach ($flags as $flag) {
            $this->flags[] = [
                'identifier' => $flag->identifier,
                'name' => $flag->name,
                'description' => $flag->description,
            ];
        }
    }
}
