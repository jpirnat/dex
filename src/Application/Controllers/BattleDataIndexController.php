<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Controllers;

use Jp\Dex\Application\Models\BattleDataIndexModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class BattleDataIndexController
{
    public function __construct(
        private BaseController $baseController,
        private BattleDataIndexModel $model,
    ) {}

    /**
     * Set data for the battle data index page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $this->baseController->setBaseVariables($request);

        $this->model->setData();
    }
}
