<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Controllers;

use Jp\Dex\Application\CookieNames;
use Jp\Dex\Application\Models\BattleDataUsageModel;
use Jp\Dex\Domain\Languages\LanguageId;
use Psr\Http\Message\ServerRequestInterface;

final readonly class BattleDataUsageController
{
    public function __construct(
        private BaseController $baseController,
        private BattleDataUsageModel $model,
    ) {}

    /**
     * Set data for the battle data usage page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $this->baseController->setBaseVariables($request);

        $month = $request->getAttribute('month');
        $formatIdentifier = $request->getAttribute('formatIdentifier');
        $rating = (int) $request->getAttribute('rating');
        $languageId = new LanguageId((int) $request->getAttribute('languageId'));

        $myFormat = $request->getCookieParams()[CookieNames::FORMAT] ?? '';
        $myRating = $request->getCookieParams()[CookieNames::RATING] ?? '';

        $this->model->setData(
            $month,
            $formatIdentifier,
            $rating,
            $myFormat,
            $myRating,
            $languageId,
        );
    }
}
