<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Controllers;

use Jp\Dex\Application\Models\BattleDataMoveModel;
use Jp\Dex\Domain\Languages\LanguageId;
use Psr\Http\Message\ServerRequestInterface;

final readonly class BattleDataMoveController
{
    public function __construct(
        private BaseController $baseController,
        private BattleDataMoveModel $model,
    ) {}

    /**
     * Set data for the battle data move page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $this->baseController->setBaseVariables($request);

        $month = $request->getAttribute('month');
        $formatIdentifier = $request->getAttribute('formatIdentifier');
        $rating = (int) $request->getAttribute('rating');
        $moveIdentifier = $request->getAttribute('moveIdentifier');
        $languageId = new LanguageId((int) $request->getAttribute('languageId'));

        $this->model->setData(
            $month,
            $formatIdentifier,
            $rating,
            $moveIdentifier,
            $languageId,
        );
    }
}
