<?php
/** @noinspection PhpFullyQualifiedNameUsageInspection */
declare(strict_types=1);

use Jp\Dex\Application\Controllers\IndexController;
use Jp\Dex\Application\Middleware\MiddlewareGroups;
use Jp\Dex\Presentation\IndexView;

// Common route parameter definitions.
$abilityIdentifier = '{abilityIdentifier:[-\w]+}';
$abilityFlagIdentifier = '{abilityFlagIdentifier:[-\w]+}';
$eggGroupIdentifier = '{eggGroupIdentifier:[-\w]+}';
$itemIdentifier = '{itemIdentifier:[-\w]+}';
$moveIdentifier = '{moveIdentifier:[-\w]+}';
$moveFlagIdentifier = '{moveFlagIdentifier:[-\w]+}';
$pokemonIdentifier = '{pokemonIdentifier:[-\w]+}';
$typeIdentifier = '{typeIdentifier:[-\w]+}';
$vgIdentifier = '{vgIdentifier:[-\w]+}';
$month = '{month:\d{4}-\d{2}}';
$formatIdentifier = '{formatIdentifier:[-\w]+}';
$rating = '{rating:\d+}';
$start = '{start:\d{4}-\d{2}}';
$end = '{end:\d{4}-\d{2}}';

// Route definitions.
return [
    ['GET', '/', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'index',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/dex/$vgIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexIndex',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexIndexController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexIndexView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/abilities", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexAbilities',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/abilities", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexAbilitiesController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexAbilitiesView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/abilities/$abilityIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexAbility',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/abilities/$abilityIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexAbilityController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexAbilityView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/ability-flags/$abilityFlagIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexAbilityFlag',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/ability-flags/$abilityFlagIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexAbilityFlagController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexAbilityFlagView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/egg-groups", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexEggGroups',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/egg-groups", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexEggGroupsController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexEggGroupsView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/egg-groups/$eggGroupIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexEggGroup',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/egg-groups/$eggGroupIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexEggGroupController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexEggGroupView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/items", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexItems',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/items", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexItemsController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexItemsView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/items/$itemIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexItem',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/items/$itemIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexItemController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexItemView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/moves", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexMoves',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/moves", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexMovesController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexMovesView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/moves/$moveIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexMove',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/moves/$moveIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexMoveController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexMoveView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/move-flags/$moveFlagIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexMoveFlag',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/move-flags/$moveFlagIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexMoveFlagController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexMoveFlagView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/natures", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexNatures',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/natures", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexNaturesController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexNaturesView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/pokemon", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexPokemons',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/pokemon", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexPokemonsController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexPokemonsView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/pokemon/$pokemonIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexPokemon',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/pokemon/$pokemonIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexPokemonController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexPokemonView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/tms", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexTms',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/tms", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexTmsController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexTmsView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/types", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexTypes',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/types", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexTypesController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexTypesView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/types/$typeIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'dexType',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/types/$typeIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\DexTypeController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\DexTypeView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/pokemon/$pokemonIdentifier/breeding/$moveIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'breedingChains',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/pokemon/$pokemonIdentifier/breeding/$moveIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\BreedingChainsController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BreedingChainsView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/advanced-pokemon-search", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'advancedPokemonSearch',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/advanced-pokemon-search", [
        'controllerClass' => \Jp\Dex\Application\Controllers\AdvancedPokemonSearchIndexController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\AdvancedPokemonSearchIndexView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['POST', "/dex/$vgIdentifier/advanced-pokemon-search", [
        'controllerClass' => \Jp\Dex\Application\Controllers\AdvancedPokemonSearchSubmitController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\AdvancedPokemonSearchSubmitView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/advanced-move-search", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'advancedMoveSearch',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/advanced-move-search", [
        'controllerClass' => \Jp\Dex\Application\Controllers\AdvancedMoveSearchIndexController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\AdvancedMoveSearchIndexView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['POST', "/dex/$vgIdentifier/advanced-move-search", [
        'controllerClass' => \Jp\Dex\Application\Controllers\AdvancedMoveSearchSubmitController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\AdvancedMoveSearchSubmitView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/tools/iv-calculator", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'ivCalculator',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/tools/iv-calculator", [
        'controllerClass' => \Jp\Dex\Application\Controllers\IvCalculatorIndexController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\IvCalculatorIndexView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['POST', "/dex/$vgIdentifier/tools/iv-calculator", [
        'controllerClass' => \Jp\Dex\Application\Controllers\IvCalculatorSubmitController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\IvCalculatorSubmitView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/tools/ev-calculator", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'evCalculator',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/tools/ev-calculator", [
        'controllerClass' => \Jp\Dex\Application\Controllers\EvCalculatorIndexController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\EvCalculatorIndexView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['POST', "/dex/$vgIdentifier/tools/ev-calculator", [
        'controllerClass' => \Jp\Dex\Application\Controllers\EvCalculatorSubmitController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\EvCalculatorSubmitView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/dex/$vgIdentifier/tools/stat-calculator", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'statCalculator',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/dex/$vgIdentifier/tools/stat-calculator", [
        'controllerClass' => \Jp\Dex\Application\Controllers\StatCalculatorIndexController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\StatCalculatorIndexView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['POST', "/dex/$vgIdentifier/tools/stat-calculator", [
        'controllerClass' => \Jp\Dex\Application\Controllers\StatCalculatorSubmitController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\StatCalculatorSubmitView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', '/battle-data', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataIndex',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', '/data/battle-data', [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataIndexController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataIndexView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/battle-data/$month", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataMonth',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$month", [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataMonthController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataMonthView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/battle-data/$month/$formatIdentifier/$rating", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataUsage',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$month/$formatIdentifier/$rating", [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataUsageController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataUsageView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', '/battle-data/current', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataUsage',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', '/data/battle-data/current', [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataUsageController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataUsageView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::CURRENT_STATS,
    ]],

    ['GET', "/battle-data/$month/$formatIdentifier/$rating/leads", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataLeads',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$month/$formatIdentifier/$rating/leads", [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataLeadsController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataLeadsView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/battle-data/$month/$formatIdentifier/$rating/pokemon/$pokemonIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataPokemon',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$month/$formatIdentifier/$rating/pokemon/$pokemonIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataPokemonController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataPokemonView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/battle-data/$month/$formatIdentifier/$rating/abilities/$abilityIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataAbility',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$month/$formatIdentifier/$rating/abilities/$abilityIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataAbilityController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataAbilityView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/battle-data/$month/$formatIdentifier/$rating/items/$itemIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataItem',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$month/$formatIdentifier/$rating/items/$itemIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataItemController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataItemView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/battle-data/$month/$formatIdentifier/$rating/moves/$moveIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataMove',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$month/$formatIdentifier/$rating/moves/$moveIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataMoveController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataMoveView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    // Averaged
    ['GET', "/battle-data/$start-to-$end/$formatIdentifier/$rating", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataAveragedUsage',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$start-to-$end/$formatIdentifier/$rating", [
        'controllerClass' => \Jp\Dex\Application\Controllers\AveragedUsageController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\AveragedUsageView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/battle-data/$start-to-$end/$formatIdentifier/$rating/leads", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataAveragedLeads',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$start-to-$end/$formatIdentifier/$rating/leads", [
        'controllerClass' => \Jp\Dex\Application\Controllers\AveragedLeadsController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\AveragedLeadsView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', "/battle-data/$start-to-$end/$formatIdentifier/$rating/pokemon/$pokemonIdentifier", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataAveragedPokemon',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', "/data/battle-data/$start-to-$end/$formatIdentifier/$rating/pokemon/$pokemonIdentifier", [
        'controllerClass' => \Jp\Dex\Application\Controllers\AveragedPokemonController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\AveragedPokemonView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    // Charts
    ['GET', '/battle-data/chart', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'battleDataChart',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['POST', '/battle-data/chart', [
        'controllerClass' => \Jp\Dex\Application\Controllers\BattleDataChartController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Dex\Presentation\BattleDataChartView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['GET', '/about', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'about',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    // Errors
    ['GET', '/404', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'error404',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],

    ['GET', '/error', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'error',
        'middlewareClasses' => MiddlewareGroups::ERROR,
    ]],
];
