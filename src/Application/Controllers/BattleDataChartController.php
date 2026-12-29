<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Controllers;

use Jp\Dex\Application\Models\BattleDataChartModel;
use Jp\Dex\Domain\Languages\LanguageId;
use Psr\Http\Message\ServerRequestInterface;

final readonly class BattleDataChartController
{
    public function __construct(
        private BattleDataChartModel $model,
    ) {}

    /**
     * Set data for the battle data chart page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $lines = $data['lines'] ?? [];

        $languageId = new LanguageId((int) $request->getAttribute('languageId'));

        $this->model->setData($lines, $languageId);
    }
}
