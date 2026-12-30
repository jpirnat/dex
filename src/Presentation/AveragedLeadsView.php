<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\AveragedLeadsModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AveragedLeadsView
{
    public function __construct(
        private AveragedLeadsModel $model,
    ) {}

    /**
     * Get data for the stats averaged leads page.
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
            'pokemons' => $this->model->pokemons,
        ]]);
    }
}
