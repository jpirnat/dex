<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Types\DexTypeRepositoryInterface;
use Jp\Dex\Domain\Types\TypeMatchupRepositoryInterface;
use Jp\Dex\Domain\Types\TypeRepositoryInterface;
use Jp\Dex\Domain\Versions\GenerationId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexTypesModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $types = [];

    /** @var int[][] $multipliers */
    private(set) array $multipliers = [];


    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly DexTypeRepositoryInterface $dexTypeRepository,
        private readonly TypeRepositoryInterface $typeRepository,
        private readonly TypeMatchupRepositoryInterface $typeMatchupRepository,
    ) {}


    /**
     * Set data for the dex types page.
     */
    public function setData(
        string $vgIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->types = [];
        $this->multipliers = [];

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
            'text' => 'Types',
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
        ];

        $dexTypes = $this->dexTypeRepository->getMainByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        $types = $this->typeRepository->getMainByVersionGroup($versionGroup->id);
        foreach ($dexTypes as $dexType) {
            $type = $types[$dexType->identifier];
            $this->types[] = [
                'identifier' => $dexType->identifier,
                'name' => $dexType->name,
                'symbolIcon' => $type->symbolIcon,
                'nameIcon' => $dexType->icon,
            ];
        }

        // Get this generation's type chart.
        $typeMatchups = $this->typeMatchupRepository->getByGeneration(
            $versionGroup->generationId
        );
        foreach ($typeMatchups as $typeMatchup) {
            $attackingTypeIdentifier = $typeMatchup->attackingTypeIdentifier;
            $defendingTypeIdentifier = $typeMatchup->defendingTypeIdentifier;
            $multiplier = $typeMatchup->multiplier;

            $this->multipliers[$attackingTypeIdentifier][$defendingTypeIdentifier] = $multiplier;
        }
    }
}
