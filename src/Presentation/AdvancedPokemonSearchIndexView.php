<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\AdvancedPokemonSearch\AdvancedPokemonSearchIndexModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AdvancedPokemonSearchIndexView
{
    public function __construct(
        private AdvancedPokemonSearchIndexModel $model,
    ) {}

    /**
     * Get data for the advanced Pokémon search page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'breadcrumbs' => $this->model->breadcrumbs,
            'versionGroups' => $this->model->versionGroups,

            'versionGroup' => $this->model->versionGroup,
            'types' => $this->model->types,
            'abilities' => $this->model->abilities,
            'eggGroups' => $this->model->eggGroups,
            'genderRatios' => $this->model->genderRatios,
            'moves' => $this->model->moves,
            'stats' => $this->model->stats,
        ]]);
    }
}
