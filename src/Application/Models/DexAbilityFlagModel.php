<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Abilities\DexAbilityRepositoryInterface;
use Jp\Dex\Domain\Abilities\Flags\AbilityFlagNotFoundException;
use Jp\Dex\Domain\Abilities\Flags\AbilityFlagRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexAbilityFlagModel
{
    private(set) string $redirect = '';
    private(set) string $title = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $flag = [];
    private(set) array $abilities = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly AbilityFlagRepositoryInterface $flagRepository,
        private readonly DexAbilityRepositoryInterface $dexAbilityRepository,
    ) {}

    /**
     * Set data for the dex ability flag page.
     */
    public function setData(
        string $vgIdentifier,
        string $abilityFlagIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->flag = [];
        $this->abilities = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        try {
            $flag = $this->flagRepository->getByIdentifier($abilityFlagIdentifier);
        } catch (AbilityFlagNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/abilities";
            return;
        }

        $dexFlag = $this->flagRepository->getByIdPlural(
            $versionGroup->id,
            $flag->id,
            $languageId,
        );

        $this->title = "Porydex - Ability Flags - $dexFlag->name";
        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'url' => "/dex/$versionGroup->identifier/abilities",
            'text' => 'Abilities',
        ], [
            'url' => "/dex/$versionGroup->identifier/abilities#flags",
            'text' => 'Flags',
        ], [
            'text' => $dexFlag->name,
        ]];

        $versionGroups = $this->vgRepository->getWithAbilityFlag($flag->id);
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
        ];

        $this->flag = [
            'identifier' => $dexFlag->identifier,
            'name' => $dexFlag->name,
            'description' => $dexFlag->description,
        ];

        $this->abilities = $this->dexAbilityRepository->getByVgAndFlag(
            $versionGroup->id,
            $flag->id,
            $languageId,
        );
    }
}
