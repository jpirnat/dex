<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use DateTimeImmutable;
use Jp\Dex\Application\Models\BattleDataIndexModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataIndexView
{
    public function __construct(
        private BattleDataIndexModel $model,
    ) {}

    /**
     * Get data for the battle data index page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'breadcrumbs' => $this->model->breadcrumbs,

            'years' => $this->model->years,
        ]]);
    }
}
