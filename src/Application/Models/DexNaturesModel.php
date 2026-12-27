<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Natures\DexNatureRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexNaturesModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $natures = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly DexNatureRepositoryInterface $dexNatureRepository,
    ) {}

    /**
     * Set data for the dex natures page.
     */
    public function setData(
        string $vgIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->natures = [];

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
            'text' => 'Natures',
        ]];

        $versionGroups = $this->vgRepository->getWithNatures();
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
        ];

        $this->natures = $this->dexNatureRepository->getByLanguage($languageId);
    }
}
