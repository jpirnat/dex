<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\TextLinks;

final class TextLinkPokemon
{
    public function __construct(
        private(set) readonly string $vgIdentifier,
        private(set) readonly string $pokemonIdentifier,
        private(set) readonly string $pokemonName,
    ) {}

    public string $linkHtml {
        get {
            $vgIdentifier = $this->vgIdentifier;
            $pokemonIdentifier = $this->pokemonIdentifier;
            $pokemonName = $this->pokemonName;
            return "<a class=\"dex-link\" href=\"/dex/$vgIdentifier/pokemon/$pokemonIdentifier\">$pokemonName</a>";
        }
    }
}
