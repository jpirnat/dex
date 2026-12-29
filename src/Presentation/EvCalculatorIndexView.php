<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\EvCalculator\EvCalculatorIndexModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EvCalculatorIndexView
{
    public function __construct(
        private EvCalculatorIndexModel $model,
    ) {}

    /**
     * Get data for the EV calculator page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'breadcrumbs' => $this->model->breadcrumbs,
            'versionGroups' => $this->model->versionGroups,

            'versionGroup' => $this->model->versionGroup,
            'pokemons' => $this->model->pokemons,
            'natures' => $this->model->natures,
            'stats' => $this->model->stats,
        ]]);
    }
}
