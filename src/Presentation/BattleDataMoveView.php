<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataMoveModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataMoveView
{
    public function __construct(
        private BattleDataMoveModel $model,
    ) {}

    /**
     * Get data for the battle data move page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'format' => $this->model->format,
            'versionGroup' => $this->model->versionGroup,
            'breadcrumbs' => $this->model->breadcrumbs,
            'prevMonth' => $this->model->prevMonth,
            'thisMonth' => $this->model->thisMonth,
            'nextMonth' => $this->model->nextMonth,
            'ratings' => $this->model->ratings,
            'rating' => $this->model->rating,
            'move' => $this->model->move,
            'speedName' => $this->model->speedName,
            'pokemons' => $this->model->pokemons,
        ]]);
    }
}
