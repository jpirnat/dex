<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Moves\MoveId;
use Jp\Dex\Domain\Pokemon\PokemonId;
use Jp\Dex\Domain\Types\TypeId;
use Jp\Dex\Domain\Versions\GenerationId;
use Jp\Dex\Domain\Versions\VersionGroup;
use Jp\Dex\Domain\Versions\VersionGroupId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

/**
 * This model is used to determine the version group being queried by the dex,
 * and also to get other version groups for navigation purposes.
 */
final class VersionGroupModel
{
    private(set) VersionGroup $versionGroup;

    /** @var VersionGroup[] $versionGroups */
    private(set) array $versionGroups = [];


    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
    ) {}


    /**
     * Set the version group by its identifier.
     *
     * @throws VersionGroupNotFoundException if no version group exists with this identifier.
     */
    public function setByIdentifier(string $vgIdentifier): VersionGroupId
    {
        $this->versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);

        return $this->versionGroup->id;
    }

    /**
     * Set the navigable version groups to all since the given version group.
     */
    public function setSinceGeneration(GenerationId $generationId): void
    {
        $this->versionGroups = $this->vgRepository->getSinceGeneration($generationId);
    }

    /**
     * Set the navigable version groups to those that use these stat formulas.
     */
    public function setWithStatFormulaType(string $statFormulaType): void
    {
        $this->versionGroups = $this->vgRepository->getWithStatFormulaType($statFormulaType);
    }
}
