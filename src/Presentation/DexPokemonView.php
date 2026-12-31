<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\DexPokemon\DexPokemonModel;
use Jp\Dex\Application\Models\DexPokemon\DexPokemonMove;
use Jp\Dex\Application\Models\DexPokemon\DexPokemonMoveMethod;
use Jp\Dex\Domain\Items\MachineType;
use Jp\Dex\Domain\PokemonMoves\MoveMethodId;
use Jp\Dex\Domain\Versions\DexVersionGroup;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class DexPokemonView
{
    public function __construct(
        private DexPokemonModel $model,
        private DexFormatter $dexFormatter,
        private EvolutionTableFormatter $evolutionTableFormatter,
    ) {}

    /**
     * Get data for the dex Pokémon page.
     */
    public function getData(): ResponseInterface
    {
        $evolutionTableRows = $this->model->dexPokemonEvolutionsModel->evolutionTableRows;
        $evolutionTableRows = $this->evolutionTableFormatter->formatRows($evolutionTableRows);

        $dexPokemonMovesModel = $this->model->dexPokemonMovesModel;
        $learnsetVgs = $dexPokemonMovesModel->learnsetVgs;
        $methods = $dexPokemonMovesModel->methods;

        // Sort moves within each move method.
        $byName = function (DexPokemonMove $a, DexPokemonMove $b): int {
            return $a->name <=> $b->name;
        };

        $vgIdentifiers = array_map(function (DexVersionGroup $vg): string {
            return $vg->identifier;
        }, $learnsetVgs);
        $byMachine = function (DexPokemonMove $a, DexPokemonMove $b) use ($vgIdentifiers): int {
            $aVgData = $a->versionGroupData;
            $bVgData = $b->versionGroupData;

            // Get the most recent version groups in which each move was a TM.
            // Since version groups are already sorted, we just need to iterate
            // backwards through $vgIdentifiers until we hit one whose identifier
            // has move vgData.
            $keys = array_keys($vgIdentifiers);
            $count = count($keys);
            $aHowFarBack = 1;
            $bHowFarBack = 1;
            for (; ; $aHowFarBack++) {
                $vgIdentifier = $vgIdentifiers[$keys[$count - $aHowFarBack]];
                if (isset($aVgData[$vgIdentifier])) {
                    break;
                }
            }
            for (; ; $bHowFarBack++) {
                $vgIdentifier = $vgIdentifiers[$keys[$count - $bHowFarBack]];
                if (isset($bVgData[$vgIdentifier])) {
                    break;
                }
            }

            // Get the version group identifiers we settled on.
            $aVgIdentifier = $vgIdentifiers[$keys[$count - $aHowFarBack]];
            $bVgIdentifier = $vgIdentifiers[$keys[$count - $bHowFarBack]];

            // Get a sortable number for both TMs.
            // TMs should always come before TRs, and TRs should always come before HMs.
            $aMachine = $aVgData[$aVgIdentifier] ?? [];
            $bMachine = $bVgData[$bVgIdentifier] ?? [];
            $aNumber = $aMachine['number'] ?? 999;
            $bNumber = $bMachine['number'] ?? 999;
            if (($aMachine['machineType'] ?? '') === MachineType::TR) {
                $aNumber += 200;
            }
            if (($bMachine['machineType'] ?? '') === MachineType::TR) {
                $bNumber += 200;
            }
            if (($aMachine['machineType'] ?? '') === MachineType::HM) {
                $aNumber += 400;
            }
            if (($bMachine['machineType'] ?? '') === MachineType::HM) {
                $bNumber += 400;
            }

            // If these moves have different TM numbers, the one with the lower TM number comes first.
            if ($comparison = $aNumber <=> $bNumber) {
                return $comparison;
            }

            // If these moves have the same TM number, the one from the later game comes first.
            return $aHowFarBack <=> $bHowFarBack;
        };

        foreach ($methods as $moveMethodId => $method) {
            switch ($moveMethodId) {
                // TODO: sorting algorithms for the other methods.
                case MoveMethodId::MACHINE:
                    $method->sortMoves($byMachine);
                    break;
                case MoveMethodId::EGG:
                case MoveMethodId::TUTOR:
                    $method->sortMoves($byName);
                    break;
            }
        }

        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'breadcrumbs' => $this->model->breadcrumbs,
            'versionGroups' => $this->model->versionGroups,

            'versionGroup' => $this->model->versionGroup,
            'pokemon' => $this->model->pokemon,
            'stats' => $this->model->stats,
            'locale' => $this->model->locale,

            'types' => $this->model->dexPokemonMatchupsModel->types,
            'damageTaken' => $this->model->dexPokemonMatchupsModel->damageTaken,
            'damageTakenAbilities' => $this->model->dexPokemonMatchupsModel->abilities,

            'breedingPartnersSearchUrl' => $this->model->breedingPartnersSearchUrl,

            'evolutionTableRows' => $evolutionTableRows,

            'categories' => $this->model->dexPokemonMovesModel->categories,
            'methods' => $this->formatDexPokemonMoveMethods($methods),
            'learnsetVgs' => $this->dexFormatter->formatDexVersionGroups($learnsetVgs),
        ]]);
    }

    /**
     * Transform an array of dex Pokémon move method objects into a renderable
     * data array.
     *
     * @param DexPokemonMoveMethod[] $dexPokemonMoveMethods
     */
    public function formatDexPokemonMoveMethods(array $dexPokemonMoveMethods): array
    {
        $methods = [];

        foreach ($dexPokemonMoveMethods as $method) {
            $methods[] = $method->toArray;
        }

        return $methods;
    }
}
