<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\DexTypesModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class DexTypesView
{
    public function __construct(
        private DexTypesModel $model,
    ) {}

    /**
     * Get data for the dex types page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'breadcrumbs' => $this->model->breadcrumbs,
            'versionGroups' => $this->model->versionGroups,

            'versionGroup' => $this->model->versionGroup,
            'types' => $this->model->types,
            'multipliers' => $this->model->multipliers,
        ]]);
    }
}
