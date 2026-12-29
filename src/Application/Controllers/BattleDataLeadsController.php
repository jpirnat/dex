<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Controllers;

use Jp\Dex\Application\Models\BattleDataLeadsModel;
use Jp\Dex\Domain\Languages\LanguageId;
use Psr\Http\Message\ServerRequestInterface;

final readonly class BattleDataLeadsController
{
    public function __construct(
        private BaseController $baseController,
        private BattleDataLeadsModel $model,
    ) {}

    /**
     * Set data for the battle data leads page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $this->baseController->setBaseVariables($request);

        $month = $request->getAttribute('month');
        $formatIdentifier = $request->getAttribute('formatIdentifier');
        $rating = (int) $request->getAttribute('rating');
        $languageId = new LanguageId((int) $request->getAttribute('languageId'));

        $this->model->setData(
            $month,
            $formatIdentifier,
            $rating,
            $languageId,
        );
    }
}
