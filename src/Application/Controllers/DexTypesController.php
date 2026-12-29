<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Controllers;

use Jp\Dex\Application\Models\DexTypesModel;
use Jp\Dex\Domain\Languages\LanguageId;
use Psr\Http\Message\ServerRequestInterface;

final readonly class DexTypesController
{
    public function __construct(
        private BaseController $baseController,
        private DexTypesModel $model,
    ) {}

    /**
     * Set data for the dex types page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $this->baseController->setBaseVariables($request);

        $vgIdentifier = $request->getAttribute('vgIdentifier');
        $languageId = new LanguageId((int) $request->getAttribute('languageId'));

        $this->model->setData($vgIdentifier, $languageId);
    }
}
