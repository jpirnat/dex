<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\DexTypeModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class DexTypeView
{
    public function __construct(
        private DexTypeModel $model,
    ) {}

    /**
     * Get data for the dex type page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'breadcrumbs' => $this->model->breadcrumbs,
            'versionGroups' => $this->model->versionGroups,

            'versionGroup' => $this->model->versionGroup,
            'type' => $this->model->type,
            'types' => $this->model->types,
            'damageDealt' => $this->model->damageDealt,
            'damageTaken' => $this->model->damageTaken,
            'pokemons' => $this->model->pokemon,
            'stats' => $this->model->stats,
            'moves' => $this->model->moves,
        ]]);
    }
}
