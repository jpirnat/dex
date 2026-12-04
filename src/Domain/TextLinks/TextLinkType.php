<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\TextLinks;

final class TextLinkType
{
    public function __construct(
        private(set) readonly string $vgIdentifier,
        private(set) readonly string $typeIdentifier,
        private(set) readonly string $typeName,
    ) {}

    public string $linkHtml {
        get {
            $vgIdentifier = $this->vgIdentifier;
            $typeIdentifier = $this->typeIdentifier;
            $typeName = $this->typeName;
            return "<a class=\"dex-link\" href=\"/dex/$vgIdentifier/types/$typeIdentifier\">$typeName</a>";
        }
    }
}
