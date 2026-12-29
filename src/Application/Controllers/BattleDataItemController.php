<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Controllers;

use Jp\Dex\Application\Models\BattleDataItemModel;
use Jp\Dex\Domain\Languages\LanguageId;
use Psr\Http\Message\ServerRequestInterface;

final readonly class BattleDataItemController
{
    public function __construct(
        private BaseController $baseController,
        private BattleDataItemModel $model,
    ) {}

    /**
     * Set data for the battle data item page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $this->baseController->setBaseVariables($request);

        $month = $request->getAttribute('month');
        $formatIdentifier = $request->getAttribute('formatIdentifier');
        $rating = (int) $request->getAttribute('rating');
        $itemIdentifier = $request->getAttribute('itemIdentifier');
        $languageId = new LanguageId((int) $request->getAttribute('languageId'));

        $this->model->setData(
            $month,
            $formatIdentifier,
            $rating,
            $itemIdentifier,
            $languageId,
        );
    }
}
