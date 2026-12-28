<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\AdvancedPokemonSearch\AdvancedPokemonSearchSubmitModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AdvancedPokemonSearchSubmitView
{
    public function __construct(
        private AdvancedPokemonSearchSubmitModel $model,
    ) {}

    /**
     * Get data for the advanced Pokémon search page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'pokemons' => $this->model->pokemons,
        ]]);
    }
}
