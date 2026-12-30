<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataPokemon\BattleDataPokemonModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataPokemonView
{
    public function __construct(
        private BattleDataPokemonModel $model,
    ) {}

    /**
     * Get data for the battle data Pokémon page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'format' => $this->model->format,
            'versionGroup' => $this->model->versionGroup,
            'breadcrumbs' => $this->model->breadcrumbs,
            'prevMonth' => $this->model->prevMonth,
            'thisMonth' => $this->model->thisMonth,
            'nextMonth' => $this->model->nextMonth,
            'ratings' => $this->model->ratings,
            'rating' => $this->model->rating,
            'prevRank' => $this->model->prevRank,
            'nextRank' => $this->model->nextRank,

            'pokemon' => $this->model->pokemon,
            'stats' => $this->model->stats,
            'rawCount' => $this->model->rawCount,
            'averageWeight' => $this->model->averageWeight,
            'viabilityCeiling' => $this->model->viabilityCeiling,
            'abilities' => $this->model->abilities,
            'items' => $this->model->items,
            'spreads' => $this->model->spreads,
            'moves' => $this->model->moves,
            'teraTypes' => $this->model->teraTypes,
            'teammates' => $this->model->teammates,
            'counters' => $this->model->counters,
            'months' => $this->model->months,
        ]]);
    }
}
