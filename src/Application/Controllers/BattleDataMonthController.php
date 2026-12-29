<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Controllers;

use Jp\Dex\Application\Models\BattleDataMonthModel;
use Jp\Dex\Domain\Languages\LanguageId;
use Psr\Http\Message\ServerRequestInterface;

final readonly class BattleDataMonthController
{
    public function __construct(
        private BaseController $baseController,
        private BattleDataMonthModel $model,
    ) {}

    /**
     * Set data for the battle data month page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $this->baseController->setBaseVariables($request);

        $month = $request->getAttribute('month');
        $languageId = new LanguageId((int) $request->getAttribute('languageId'));

        $this->model->setData(
            $month,
            $languageId,
        );
    }
}
