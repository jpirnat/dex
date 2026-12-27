<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Versions\GenerationId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexIndexModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
    ) {}

    /**
     * Set data for the dex index page.
     */
    public function setData(
        string $vgIdentifier,
    ): void {
        $this->redirect = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        $this->breadcrumbs = [[
            'text' => 'Dex',
        ]];

        $versionGroups = $this->vgRepository->getSinceGeneration(new GenerationId(1));
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
            'hasAbilities' => $versionGroup->hasAbilities,
            'hasNatures' => $versionGroup->hasNatures,
            'hasTms' => $versionGroup->id->hasTms(),
            'hasBreeding' => $versionGroup->hasBreeding,
            'statFormulaType' => $versionGroup->statFormulaType,
        ];
    }
}
