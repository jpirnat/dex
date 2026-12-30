<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataLeadsModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataLeadsView
{
    public function __construct(
        private BattleDataLeadsModel $model,
    ) {}

    /**
     * Get data for the battle data leads page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'format' => $this->model->format,
            'breadcrumbs' => $this->model->breadcrumbs,
            'prevMonth' => $this->model->prevMonth,
            'thisMonth' => $this->model->thisMonth,
            'nextMonth' => $this->model->nextMonth,
            'ratings' => $this->model->ratings,
            'rating' => $this->model->rating,
            'speedName' => $this->model->speedName,
            'pokemons' => $this->model->pokemons,
            'months' => $this->model->months,
        ]]);
    }
}
