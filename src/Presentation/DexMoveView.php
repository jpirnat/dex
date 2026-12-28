<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\DexMove\DexMoveModel;
use Jp\Dex\Application\Models\DexMove\DexMovePokemon;
use Jp\Dex\Application\Models\DexMove\DexMovePokemonMethod;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class DexMoveView
{
    public function __construct(
        private DexMoveModel $model,
        private DexFormatter $dexFormatter,
    ) {}

    /**
     * Get data for the dex move page.
     */
    public function getData(): ResponseInterface
    {
        $dexMovePokemonModel = $this->model->dexMovePokemonModel;
        $learnsetVgs = $dexMovePokemonModel->learnsetVgs;
        $stats = $dexMovePokemonModel->stats;
        $methods = $dexMovePokemonModel->methods;

        // Sort Pokémon within each move method.
        $bySort = function (DexMovePokemon $a, DexMovePokemon $b): int {
            return $a->sort <=> $b->sort;
        };
        foreach ($methods as $method) {
            $method->sortPokemon($bySort);
        }

        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'breadcrumbs' => $this->model->breadcrumbs,
            'versionGroups' => $this->model->versionGroups,

            'versionGroup' => $this->model->versionGroup,
            'move' => $this->model->move + $this->model->detailedData,
            'statChanges' => $this->model->statChanges,
            'types' => $this->model->types,
            'damageDealt' => $this->model->damageDealt,
            'flags' => $this->model->flags,

            'methods' => $this->formatDexMovePokemonMethods($methods),
            'learnsetVgs' => $this->dexFormatter->formatDexVersionGroups($learnsetVgs),
            'stats' => $stats,
        ]]);
    }

    /**
     * Transform an array of dex move Pokémon method objects into a renderable
     * data array.
     *
     * @param DexMovePokemonMethod[] $dexMovePokemonMethods
     */
    private function formatDexMovePokemonMethods(array $dexMovePokemonMethods): array
    {
        $methods = [];

        foreach ($dexMovePokemonMethods as $method) {
            $methods[] = $method->asArray;
        }

        return $methods;
    }
}
