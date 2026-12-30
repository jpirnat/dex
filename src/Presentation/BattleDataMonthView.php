<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataMonthModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataMonthView
{
    public function __construct(
        private BattleDataMonthModel $model,
    ) {}

    /**
     * Get data for the battle data month page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'title' => $this->model->title,
            'breadcrumbs' => $this->model->breadcrumbs,
            'prevMonth' => $this->model->prevMonth,
            'thisMonth' => $this->model->thisMonth,
            'nextMonth' => $this->model->nextMonth,
            'generations' => $this->model->generations,
        ]]);
    }
}
