<?php
/** @noinspection PhpFullyQualifiedNameUsageInspection */
declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return function(ContainerConfigurator $configurator) {
    $services = $configurator->services()
        ->defaults()
            ->autowire()
            ->public()
            ->bind('string $errorEmailAddress', '%env(ERROR_EMAIL_ADDRESS)%')
            ->bind('string $projectRoot', __DIR__ . '/..')
    ;

    // Main database connection.
    $services->set(PDO::class)
        ->class(PDO::class)
        ->args([
            'mysql:host=%env(DB_HOST)%;port=%env(DB_PORT)%;dbname=%env(DB_NAME)%;charset=utf8mb4',
            '%env(DB_USER)%',
            '%env(DB_PASS)%',
            [
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ],
        ])
    ;

    // Database setup connection.
    $services->set('$dbsetup')
        ->class(PDO::class)
        ->args([
            'mysql:host=%env(DB_HOST)%;port=%env(DB_PORT)%;dbname=%env(DB_NAME)%;charset=utf8mb4',
            '%env(DB_SETUP_USER)%',
            '%env(DB_SETUP_PASS)%',
            [
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                Pdo\Mysql::ATTR_LOCAL_INFILE => true,
            ],
        ])
    ;

    // Email
    $services->set(\Symfony\Component\Mailer\MailerInterface::class)
        ->factory([\Jp\Dex\Infrastructure\MailerStaticFactory::class, 'createMailer'])
        ->args([
            '%env(EMAIL_HOST)%',
            '%env(EMAIL_PORT)%',
            '%env(EMAIL_USER)%',
            '%env(EMAIL_PASS)%',
        ])
    ;

    // Other vendor classes.
    $services->set(\League\Flysystem\Local\LocalFilesystemAdapter::class)
        ->arg('$location', __DIR__ . '/..')
    ;
    $services->alias(
        \League\Flysystem\FilesystemAdapter::class,
        \League\Flysystem\Local\LocalFilesystemAdapter::class,
    );
    $services->set(\League\Flysystem\Filesystem::class);

    $services->set(\GuzzleHttp\Client::class);

    // Import almost everything.
    $services->load('Jp\\Dex\\Application\\', '../src/Application')
        ->exclude([
            '../src/Application/Models/BreedingChains/BreedingChainRecord.php',
            '../src/Application/Models/DexMove/DexMovePokemon.php',
            '../src/Application/Models/DexMove/DexMovePokemonMethod.php',
            '../src/Application/Models/DexPokemon/DexPokemonMove.php',
            '../src/Application/Models/DexPokemon/DexPokemonMoveMethod.php',
            '../src/Application/Models/IvCalculator/IvCalculatorPokemon.php',
            '../src/Application/Models/StatsAveragedLeads/LeadsData.php',
            '../src/Application/Models/StatsAveragedPokemon/AbilityData.php',
            '../src/Application/Models/StatsAveragedPokemon/ItemData.php',
            '../src/Application/Models/StatsAveragedPokemon/MoveData.php',
            '../src/Application/Models/StatsAveragedUsage/UsageData.php',
            '../src/Application/Models/StatsPokemon/StatData.php',
        ])
    ;

    $services->load('Jp\\Dex\\Infrastructure\\', '../src/Infrastructure');
    $services->load('Jp\\Dex\\Presentation\\', '../src/Presentation');

    // Domain services
    $services->set(\Jp\Dex\Domain\Abilities\AbilityTypeMatchups::class);
    $services->set(\Jp\Dex\Domain\BreedingChains\BreedingChainFinder::class);
    $services->set(\Jp\Dex\Domain\Evolutions\EvolutionFormatter::class);
    $services->set(\Jp\Dex\Domain\Import\Champions\AbilityDescriptionImporter::class);
    $services->set(\Jp\Dex\Domain\Import\Champions\AbilityImporter::class);
    $services->set(\Jp\Dex\Domain\Import\Champions\ItemDescriptionImporter::class);
    $services->set(\Jp\Dex\Domain\Import\Champions\ItemImporter::class);
    $services->set(\Jp\Dex\Domain\Import\Champions\MoveDescriptionImporter::class);
    $services->set(\Jp\Dex\Domain\Import\Champions\MoveImporter::class);
    $services->set(\Jp\Dex\Domain\Import\Champions\PokemonImporter::class);
    $services->set(\Jp\Dex\Domain\PokemonMoves\PokemonMoveFormatter::class);
    $services->set(\Jp\Dex\Domain\BattleData\Usage\Averaged\MonthsCounter::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\UsageTrendGenerator::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\LeadUsageTrendGenerator::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\MovesetAbilityTrendGenerator::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\MovesetItemTrendGenerator::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\MovesetMoveTrendGenerator::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\MovesetTeraTrendGenerator::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\UsageAbilityTrendGenerator::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\UsageItemTrendGenerator::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\UsageMoveTrendGenerator::class);
    $services->set(\Jp\Dex\Domain\Calculators\HiddenPowerCalculator::class);
    $services->set(\Jp\Dex\Domain\Calculators\StatCalculator::class);
    $services->set(\Jp\Dex\Domain\BattleData\Trends\Generators\TrendPointCalculator::class);

    $services->load('Jp\\Dex\\Domain\\Import\\', '../src/Domain/Import')
        ->exclude([
            '../src/Domain/Import/SmogonStats/Extractors/Exceptions/*',
            '../src/Domain/Import/SmogonStats/Showdown/*',
            '../src/Domain/Import/SmogonStats/Structs/*',
        ])
    ;

    // Some other global classes we need
    $services->set(IntlDateFormatter::class)
        ->class(IntlDateFormatter::class)
        ->args([null, null, null])
    ;
    $services->set(NumberFormatter::class)
        ->class(NumberFormatter::class)
        ->args([null, null])
    ;


    // Templating
    $services->set(\Twig\Loader\FilesystemLoader::class)
        ->arg('$paths', [__DIR__ . '/../templates'])
    ;

    $services->alias(
        \Twig\Loader\LoaderInterface::class,
        \Twig\Loader\FilesystemLoader::class
    );

    $services->set(\Twig\Environment::class)
        ->arg('$options', [
            'cache' => __DIR__ . '/../templates/cache',
            'auto_reload' => true,
        ]);

    $services->alias(
        \Jp\Dex\Presentation\RendererInterface::class,
        \Jp\Dex\Infrastructure\TwigRenderer::class
    );


    // Middleware
    $services->set(\Jp\Dex\Application\Middleware\HtmlErrorMiddleware::class)
        ->arg('$environment', '%env(ENVIRONMENT)%')
    ;
    $services->set(\Jp\Dex\Application\Middleware\JsonErrorMiddleware::class)
        ->arg('$environment', '%env(ENVIRONMENT)%')
    ;


    // Interfaces
    $services->alias(
        \Jp\Dex\Domain\Abilities\AbilityDescriptionRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseAbilityDescriptionRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Abilities\Flags\AbilityFlagRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseAbilityFlagRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Abilities\AbilityNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseAbilityNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Abilities\AbilityRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseAbilityRepository::class
    );
    $services->alias(
        \Jp\Dex\Application\Models\AdvancedMoveSearch\AdvancedMoveSearchQueriesInterface::class,
        \Jp\Dex\Infrastructure\DatabaseAdvancedMoveSearchQueries::class
    );
    $services->alias(
        \Jp\Dex\Application\Models\AdvancedPokemonSearch\AdvancedPokemonSearchQueriesInterface::class,
        \Jp\Dex\Infrastructure\DatabaseAdvancedPokemonSearchQueries::class
    );
    $services->alias(
        \Jp\Dex\Domain\Usage\BattleDataAbilityPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataAbilityPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Usage\BattleDataItemPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataItemPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Leads\BattleDataLeadsPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataLeadsPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Usage\BattleDataMovePokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataMovePokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Abilities\BattleDataPokemonAbilityRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataPokemonAbilityRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Counters\BattleDataPokemonCounterRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataPokemonCounterRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Items\BattleDataPokemonItemRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataPokemonItemRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Moves\BattleDataPokemonMoveRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataPokemonMoveRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Spreads\BattleDataPokemonSpreadRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataPokemonSpreadRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Teammates\BattleDataPokemonTeammateRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataPokemonTeammateRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Types\BattleDataPokemonTeraTypeRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataPokemonTeraTypeRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Usage\BattleDataUsagePokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataUsagePokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BreedingChains\BreedingChainQueriesInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBreedingChainQueries::class
    );
    $services->alias(
        \Jp\Dex\Domain\Characteristics\CharacteristicRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseCharacteristicRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Conditions\ConditionNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseConditionNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Abilities\DexAbilityRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexAbilityRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Categories\DexCategoryRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexCategoryRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\EggGroups\DexEggGroupRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexEggGroupRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Items\DexItemRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexItemRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Moves\DexMoveRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexMoveRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Natures\DexNatureRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexNatureRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Pokemon\DexPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Stats\DexStatRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexStatRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Types\DexTypeRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexTypeRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Versions\DexVersionGroupRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseDexVersionGroupRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\EggGroups\EggGroupRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseEggGroupRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Pokemon\ExpandedDexPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseExpandedDexPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Application\Models\IvCalculator\IvCalculatorQueriesInterface::class,
        \Jp\Dex\Infrastructure\DatabaseIvCalculatorQueries::class
    );
    $services->alias(
        \Jp\Dex\Domain\Evolutions\EvolutionRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseEvolutionRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Formats\FormatRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseFormatRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Items\ItemDescriptionRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseItemDescriptionRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Items\ItemNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseItemNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Items\ItemRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseItemRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Languages\LanguageNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseLanguageNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Languages\LanguageRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseLanguageRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Leads\Averaged\LeadsAveragedPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseLeadsAveragedPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Leads\LeadsPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseLeadsPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Leads\Averaged\LeadsRatedAveragedPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseLeadsRatedAveragedPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Leads\LeadsRatedPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseLeadsRatedPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Leads\LeadsRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseLeadsRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\MonthQueriesInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMonthQueries::class
    );
    $services->alias(
        \Jp\Dex\Domain\Moves\MoveDescriptionRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMoveDescriptionRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Moves\Flags\MoveFlagRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMoveFlagRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\PokemonMoves\MoveMethodNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMoveMethodNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\PokemonMoves\MoveMethodRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMoveMethodRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Moves\MoveNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMoveNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Moves\MoveRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMoveRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\MovesetPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\MovesetRatedAbilityRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedAbilityRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\Averaged\MovesetRatedAveragedAbilityRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedAveragedAbilityRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\Averaged\MovesetRatedAveragedItemRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedAveragedItemRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\Averaged\MovesetRatedAveragedMoveRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedAveragedMoveRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\MovesetRatedCounterRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedCounterRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\MovesetRatedItemRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedItemRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\MovesetRatedMoveRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedMoveRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\MovesetRatedPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\MovesetRatedSpreadRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedSpreadRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\MovesetRatedTeammateRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedTeammateRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Moveset\MovesetRatedTeraTypeRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseMovesetRatedTeraTypeRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Natures\NatureRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseNatureRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\PokemonMoves\PokemonMoveRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabasePokemonMoveRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Pokemon\PokemonNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabasePokemonNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Pokemon\PokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabasePokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface::class,
        \Jp\Dex\Infrastructure\DatabaseRatingQueries::class
    );
    $services->alias(
        \Jp\Dex\Domain\Import\SmogonStats\Repositories\ShowdownAbilityRepositoryInterface::class,
        \Jp\Dex\Infrastructure\Showdown\DatabaseShowdownAbilityRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Import\SmogonStats\Repositories\ShowdownFormatRepositoryInterface::class,
        \Jp\Dex\Infrastructure\Showdown\DatabaseShowdownFormatRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Import\SmogonStats\Repositories\ShowdownItemRepositoryInterface::class,
        \Jp\Dex\Infrastructure\Showdown\DatabaseShowdownItemRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Import\SmogonStats\Repositories\ShowdownMoveRepositoryInterface::class,
        \Jp\Dex\Infrastructure\Showdown\DatabaseShowdownMoveRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Import\SmogonStats\Repositories\ShowdownNatureRepositoryInterface::class,
        \Jp\Dex\Infrastructure\Showdown\SimpleShowdownNatureRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Import\SmogonStats\Repositories\ShowdownPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\Showdown\DatabaseShowdownPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Import\SmogonStats\Repositories\ShowdownTypeRepositoryInterface::class,
        \Jp\Dex\Infrastructure\Showdown\SimpleShowdownTypeRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Stats\StatNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseStatNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Stats\StatRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseStatRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\ChartQueriesInterface::class,
        \Jp\Dex\Infrastructure\DatabaseBattleDataChartQueries::class
    );
    $services->alias(
        \Jp\Dex\Domain\TextLinks\TextLinkRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseTextLinkRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Items\TmRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseTmRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Types\TypeMatchupRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseTypeMatchupRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Types\TypeNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseTypeNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Types\TypeRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseTypeRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\Averaged\UsageAveragedPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseUsageAveragedPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\UsagePokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseUsagePokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\UsageQueriesInterface::class,
        \Jp\Dex\Infrastructure\DatabaseUsageQueries::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\Averaged\UsageRatedAveragedPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseUsageRatedAveragedPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\UsageRatedPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseUsageRatedPokemonRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\UsageRatedQueriesInterface::class,
        \Jp\Dex\Infrastructure\DatabaseUsageRatedQueries::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\UsageRatedRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseUsageRatedRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\BattleData\Usage\UsageRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseUsageRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseVersionGroupRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Versions\VersionNameRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseVersionNameRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Moves\VgMoveRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseVgMoveRepository::class
    );
    $services->alias(
        \Jp\Dex\Domain\Pokemon\VgPokemonRepositoryInterface::class,
        \Jp\Dex\Infrastructure\DatabaseVgPokemonRepository::class
    );
};
