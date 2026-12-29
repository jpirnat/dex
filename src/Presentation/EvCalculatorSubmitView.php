<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\EvCalculator\EvCalculatorSubmitModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EvCalculatorSubmitView
{
    public function __construct(
        private EvCalculatorSubmitModel $model,
    ) {}

    /**
     * Get data for the EV calculator page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'evs' => $this->model->evs,
        ]]);
    }
}
