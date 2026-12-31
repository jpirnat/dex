<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\StatCalculator;

use Jp\Dex\Application\Models\IvCalculator\IvCalculatorQueriesInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Versions\GenerationId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class StatCalculatorIndexModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $pokemons = [];
    private(set) array $natures = [];
    private(set) array $stats = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly IvCalculatorQueriesInterface $queries,
    ) {}

    /**
     * Set data for the stat calculator page.
     */
    public function setData(
        string $vgIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->pokemons = [];
        $this->natures = [];
        $this->stats = [];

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
            'text' => 'Stat Calculator',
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
            'hasNatures' => $versionGroup->hasNatures,
            'statFormulaType' => $versionGroup->statFormulaType,
            'maxIv' => $versionGroup->maxIv,
            'maxEvsPerStat' => $versionGroup->maxEvsPerStat,
        ];

        $pokemons = $this->queries->getPokemons($versionGroup->id, $languageId);
        foreach ($pokemons as $pokemon) {
            $this->pokemons[] = $pokemon->toArray;
        }

        $natures = $this->queries->getNatures($languageId);
        foreach ($natures as $nature) {
            $name = $nature['name'];
            $increasedStatAbbreviation = $nature['increasedStatAbbreviation'];
            $decreasedStatAbbreviation = $nature['decreasedStatAbbreviation'];
            $expandedName = $increasedStatAbbreviation
                ? "$name (+$increasedStatAbbreviation/-$decreasedStatAbbreviation)"
                : "$name (Neutral)";

            $this->natures[] = [
                'identifier' => $nature['identifier'],
                'expandedName' => $expandedName,
            ];
        }

        $this->stats = $this->queries->getStats($versionGroup->id, $languageId);
    }
}
