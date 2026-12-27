<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\DexEggGroupModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class DexEggGroupView
{
    public function __construct(
        private DexEggGroupModel $model,
        private DexFormatter $dexFormatter,
    ) {}

    /**
     * Get data for the dex egg group page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'breadcrumbs' => $this->model->breadcrumbs,
            'versionGroups' => $this->model->versionGroups,

            'versionGroup' => $this->model->versionGroup,
            'eggGroup' => $this->model->eggGroup,
            'pokemons' => $this->dexFormatter->formatDexPokemon($this->model->pokemon),
            'stats' => $this->model->stats,
        ]]);
    }
}
