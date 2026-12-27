<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BreedingChains\BreedingChainsModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BreedingChainsView
{
    public function __construct(
        private BreedingChainsModel $model,
        private DexFormatter $dexFormatter,
    ) {}

    /**
     * Get data for the breeding chains page.
     */
    public function getData(): ResponseInterface
    {
        $chainsData = $this->model->chains;
        $chains = [];
        foreach ($chainsData as $chainId => $chain) {
            $records = [];
            foreach ($chain as $record) {
                $records[] = [
                    'icon' => $record->icon,
                    'identifier' => $record->identifier,
                    'name' => $record->name,
                    'versionGroup' => $this->dexFormatter->formatDexVersionGroup(
                        $record->versionGroup
                    ),
                    'eggGroups' => $this->dexFormatter->formatDexEggGroups(
                        $record->eggGroups,
                    ),
                    'genderRatio' => [
                        'icon' => $record->genderRatio->icon,
                        'description' => $record->genderRatio->description,
                    ],
                    'eggCycles' => $record->eggCycles,
                    'stepsToHatch' => $record->stepsToHatch,
                    'moveMethod' => $record->moveMethod,
                ];
            }
            $chains[] = [
                'id' => $chainId,
                'pokemon' => $records,
                'show' => false,
            ];
        }

        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'breadcrumbs' => $this->model->breadcrumbs,

            'pokemon' => $this->model->pokemon,
            'move' => $this->model->move,
            'chains' => $chains,
        ]]);
    }
}
