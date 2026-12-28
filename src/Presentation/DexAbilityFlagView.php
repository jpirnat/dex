<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\DexAbilityFlagModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class DexAbilityFlagView
{
    public function __construct(
        private DexAbilityFlagModel $model,
    ) {}

    /**
     * Get data for the dex ability flag page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'breadcrumbs' => $this->model->breadcrumbs,
            'versionGroups' => $this->model->versionGroups,

            'versionGroup' => $this->model->versionGroup,
            'flag' => $this->model->flag,
            'abilities' => $this->model->abilities,
        ]]);
    }
}
