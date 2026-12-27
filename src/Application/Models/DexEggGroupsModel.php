<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\EggGroups\DexEggGroup;
use Jp\Dex\Domain\EggGroups\DexEggGroupRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexEggGroupsModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];

    /** @var DexEggGroup[] $eggGroups */
    private(set) array $eggGroups = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly DexEggGroupRepositoryInterface $dexEggGroupRepository,
    ) {}

    /**
     * Set data for the dex egg groups page.
     */
    public function setData(
        string $vgIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->eggGroups = [];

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
            'text' => 'Egg Groups',
        ]];

        $versionGroups = $this->vgRepository->getWithBreeding();
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
        ];

        $dexEggGroups = $this->dexEggGroupRepository->getAll($languageId);
        foreach ($dexEggGroups as $dexEggGroup) {
            $this->eggGroups[] = [
                'identifier' => $dexEggGroup->identifier,
                'name' => $dexEggGroup->name,
            ];
        }
    }
}
