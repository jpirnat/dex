<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\IvCalculator\IvCalculatorIndexModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class IvCalculatorIndexView
{
    public function __construct(
        private IvCalculatorIndexModel $model,
    ) {}

    /**
     * Get data for the IV calculator page.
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
            'characteristics' => $this->model->characteristics,
            'types' => $this->model->types,
            'stats' => $this->model->stats,
        ]]);
    }
}
