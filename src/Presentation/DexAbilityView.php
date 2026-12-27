<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\DexAbilityModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class DexAbilityView
{
    public function __construct(
        private DexAbilityModel $model,
        private DexFormatter $dexFormatter,
    ) {}

    /**
     * Get data for the dex ability page.
     */
    public function getData(): ResponseInterface
    {
        $pokemon = $this->model->pokemon;
        $pokemon = $this->dexFormatter->formatDexPokemon($pokemon);

        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'breadcrumbs' => $this->model->breadcrumbs,
            'versionGroups' => $this->model->versionGroups,

            'versionGroup' => $this->model->versionGroup,
            'ability' => $this->model->ability,
            'flags' => $this->model->flags,
            'pokemons' => $pokemon,
            'stats' => $this->model->stats,
        ]]);
    }
}
