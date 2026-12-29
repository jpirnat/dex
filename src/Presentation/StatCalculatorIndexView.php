<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\StatCalculator\StatCalculatorIndexModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class StatCalculatorIndexView
{
    public function __construct(
        private StatCalculatorIndexModel $model,
    ) {}

    /**
     * Get data for the stat calculator page.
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
