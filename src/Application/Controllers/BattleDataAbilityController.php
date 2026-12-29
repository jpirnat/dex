<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Controllers;

use Jp\Dex\Application\Models\BattleDataAbilityModel;
use Jp\Dex\Domain\Languages\LanguageId;
use Psr\Http\Message\ServerRequestInterface;

final readonly class BattleDataAbilityController
{
    public function __construct(
        private BaseController $baseController,
        private BattleDataAbilityModel $model,
    ) {}

    /**
     * Set data for the battle data ability page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $this->baseController->setBaseVariables($request);

        $month = $request->getAttribute('month');
        $formatIdentifier = $request->getAttribute('formatIdentifier');
        $rating = (int) $request->getAttribute('rating');
        $abilityIdentifier = $request->getAttribute('abilityIdentifier');
        $languageId = new LanguageId((int) $request->getAttribute('languageId'));

        $this->model->setData(
            $month,
            $formatIdentifier,
            $rating,
            $abilityIdentifier,
            $languageId,
        );
    }
}
