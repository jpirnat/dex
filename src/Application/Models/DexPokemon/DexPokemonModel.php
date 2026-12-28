<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\DexPokemon;

use Jp\Dex\Domain\EggGroups\DexEggGroup;
use Jp\Dex\Domain\EggGroups\EggGroupIdentifier;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Languages\LanguageNotFoundException;
use Jp\Dex\Domain\Languages\LanguageRepositoryInterface;
use Jp\Dex\Domain\Pokemon\ExpandedDexPokemon;
use Jp\Dex\Domain\Pokemon\ExpandedDexPokemonRepositoryInterface;
use Jp\Dex\Domain\Pokemon\GenderRatio;
use Jp\Dex\Domain\Pokemon\PokemonNotFoundException;
use Jp\Dex\Domain\Pokemon\PokemonRepositoryInterface;
use Jp\Dex\Domain\Pokemon\VgPokemonNotFoundException;
use Jp\Dex\Domain\Stats\DexStatRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroup;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexPokemonModel
{
    private(set) string $redirect = '';
    private(set) string $title = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $pokemon = [];
    private(set) array $stats = [];
    private(set) string $locale = '';
    private(set) string $breedingPartnersSearchUrl = '';

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly PokemonRepositoryInterface $pokemonRepository,
        private readonly LanguageRepositoryInterface $languageRepository,
        private readonly ExpandedDexPokemonRepositoryInterface $expandedDexPokemonRepository,
        private readonly DexStatRepositoryInterface $dexStatRepository,
        private(set) readonly DexPokemonMatchupsModel $dexPokemonMatchupsModel,
        private(set) readonly DexPokemonEvolutionsModel $dexPokemonEvolutionsModel,
        private(set) readonly DexPokemonMovesModel $dexPokemonMovesModel,
    ) {}

    /**
     * Set data for the dex Pokémon page.
     */
    public function setData(
        string $vgIdentifier,
        string $pokemonIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = 'Porydex - Pokémon';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->pokemon = [];
        $this->stats = [];
        $this->locale = '';
        $this->breedingPartnersSearchUrl = '';

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        try {
            $pokemon = $this->pokemonRepository->getByIdentifier($pokemonIdentifier);
        } catch (PokemonNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/pokemon";
            return;
        }

        try {
            $language = $this->languageRepository->getById($languageId);
        } catch (LanguageNotFoundException) {
            $this->redirect = '/';
            return;
        }

        try {
            $expandedDexPokemon = $this->expandedDexPokemonRepository->getById(
                $versionGroup->id,
                $pokemon->id,
                $languageId,
            );
        } catch (VgPokemonNotFoundException) {
            return;
        }

        if (!$versionGroup->hasAbilities && $expandedDexPokemon->abilities) {
            $expandedDexPokemon = $expandedDexPokemon->withoutAbilities();
        }

        $this->title = "Porydex - Pokémon - $expandedDexPokemon->name";
        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'url' => "/dex/$versionGroup->identifier/pokemon",
            'text' => 'Pokémon',
        ], [
            'text' => $expandedDexPokemon->name,
        ]];

        $versionGroups = $this->vgRepository->getWithPokemon($pokemon->id);
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'id' => $versionGroup->id->value,
            'identifier' => $versionGroup->identifier,
            'generationId' => $versionGroup->generationId->value,
            'hasEvYields' => $versionGroup->hasEvYields,
            'hasBreeding' => $versionGroup->hasBreeding,
            'hasMoveDescriptions' => $versionGroup->id->hasMoveDescriptions(),
        ];

        $this->pokemon = $expandedDexPokemon->asArray;

        $this->stats = $this->dexStatRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );

        $this->locale = $language->locale;

        // Set the Pokémon's matchups.
        $this->dexPokemonMatchupsModel->setData(
            $versionGroup,
            $pokemon->id,
            $languageId,
            $expandedDexPokemon->abilities,
        );

        $this->setBreedingPartnersSearchUrl($versionGroup, $expandedDexPokemon);

        // Set the Pokémon's evolutions.
        $this->dexPokemonEvolutionsModel->setData(
            $versionGroup->id,
            $pokemon->id,
            $languageId,
        );

        $this->dexPokemonMovesModel->setData(
            $versionGroup->id,
            $pokemon->id,
            $languageId,
        );
    }

    public function setBreedingPartnersSearchUrl(
        VersionGroup $versionGroup,
        ExpandedDexPokemon $expandedDexPokemon,
    ): void {
        $eggGroups = $expandedDexPokemon->eggGroups;
        $genderRatio = $expandedDexPokemon->genderRatio->value;

        if (!$versionGroup->hasBreeding
            || $eggGroups === []
            || $eggGroups[0]->identifier === EggGroupIdentifier::UNDISCOVERED
            || $eggGroups[0]->identifier === EggGroupIdentifier::DITTO
            || $genderRatio === GenderRatio::GENDER_UNKNOWN
        ) {
            return;
        }

        $eggGroups = array_map(
            function (DexEggGroup $e): string {
                return $e->identifier;
            },
            $expandedDexPokemon->eggGroups,
        );
        $eggGroups = implode('.', $eggGroups);

        $genderRatios = GenderRatio::GENDER_UNKNOWN;
        if ($genderRatio === GenderRatio::MALE_ONLY) {
            $genderRatios .= ".$genderRatio";
        }
        if ($genderRatio === GenderRatio::FEMALE_ONLY) {
            $genderRatios .= ".$genderRatio";
        }

        $this->breedingPartnersSearchUrl = "/dex/$versionGroup->identifier/advanced-pokemon-search?eggGroups=$eggGroups&genderRatios=$genderRatios&genderRatiosOperator=none";
    }
}
