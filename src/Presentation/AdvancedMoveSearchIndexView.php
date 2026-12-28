<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\AdvancedMoveSearch\AdvancedMoveSearchIndexModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AdvancedMoveSearchIndexView
{
    public function __construct(
        private AdvancedMoveSearchIndexModel $model,
    ) {}

    /**
     * Get data for the advanced move search page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse([
            'data' => [
                'redirect' => $this->model->redirect,

                'breadcrumbs' => $this->model->breadcrumbs,
                'versionGroups' => $this->model->versionGroups,

                'versionGroup' => $this->model->versionGroup,
                'types' => $this->model->types,
                'categories' => $this->model->categories,
                'flags' => $this->model->flags,
                'pokemons' => $this->model->pokemons,
            ]
        ]);
    }
}
