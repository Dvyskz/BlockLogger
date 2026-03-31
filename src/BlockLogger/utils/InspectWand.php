<?php

declare(strict_types=1);

namespace BlockLogger\utils;

use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat as TF;

class InspectWand
{
    public static function get(): Item
    {
        $item = VanillaItems::STICK();
        $item->setCustomName(TF::RESET . TF::GOLD . "Inspector Wand");
        $item->setLore([TF::GRAY . "Hit a block to inspect it."]);
        return $item;
    }

    public static function isHolding(Player $player): bool
    {
        $item = $player->getInventory()->getItemInHand();
        return $item->equals(self::get(), false, false);
    }
}
