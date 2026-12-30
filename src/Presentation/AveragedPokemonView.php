<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\AveragedPokemonModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AveragedPokemonView
{
    public function __construct(
        private AveragedPokemonModel $model,
    ) {}

    /**
     * Set data for the stats averaged Pokémon page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'format' => $this->model->format,
            'versionGroup' => $this->model->versionGroup,
            'breadcrumbs' => $this->model->breadcrumbs,
            'ratings' => $this->model->ratings,
            'rating' => $this->model->rating,
            'startMonth' => $this->model->startMonth,
            'endMonth' => $this->model->endMonth,

            'pokemon' => $this->model->pokemon,
            'stats' => $this->model->stats,
            'abilities' => $this->model->abilities,
            'items' => $this->model->items,
            'moves' => $this->model->moves,
        ]]);
    }
}
