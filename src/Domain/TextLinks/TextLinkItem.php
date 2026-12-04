<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\TextLinks;

final class TextLinkItem
{
    public function __construct(
        private(set) readonly string $vgIdentifier,
        private(set) readonly string $itemIdentifier,
        private(set) readonly string $itemName,
    ) {}

    public string $linkHtml {
        get {
            $vgIdentifier = $this->vgIdentifier;
            $itemIdentifier = $this->itemIdentifier;
            $itemName = $this->itemName;
            return "<a class=\"dex-link\" href=\"/dex/$vgIdentifier/items/$itemIdentifier\">$itemName</a>";
        }
    }
}
