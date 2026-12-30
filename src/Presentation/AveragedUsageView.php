<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\AveragedUsageModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AveragedUsageView
{
    public function __construct(
        private AveragedUsageModel $model,
    ) {}

    /**
     * Get data for the stats averaged usage page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'format' => $this->model->format,
            'breadcrumbs' => $this->model->breadcrumbs,
            'ratings' => $this->model->ratings,
            'rating' => $this->model->rating,
            'startMonth' => $this->model->startMonth,
            'endMonth' => $this->model->endMonth,
            'showLeadsLink' => $this->model->showLeadsLink,
            'pokemons' => $this->model->pokemons,
        ]]);
    }
}
