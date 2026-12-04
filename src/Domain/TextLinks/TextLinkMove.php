<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\TextLinks;

final class TextLinkMove
{
    public function __construct(
        private(set) readonly string $vgIdentifier,
        private(set) readonly string $moveIdentifier,
        private(set) readonly string $moveName,
    ) {}

    public string $linkHtml {
        get {
            $vgIdentifier = $this->vgIdentifier;
            $moveIdentifier = $this->moveIdentifier;
            $moveName = $this->moveName;
            return "<a class=\"dex-link\" href=\"/dex/$vgIdentifier/moves/$moveIdentifier\">$moveName</a>";
        }
    }
}
