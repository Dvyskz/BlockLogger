<?php

declare(strict_types=1);

namespace BlockLogger\command;

use BlockLogger\session\InspectSession;
use BlockLogger\utils\InspectWand;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat as TF;

class BlockLogCommand extends Command
{
    private const PREFIX = TF::DARK_GRAY . "[" . TF::GOLD . "BlockLog" . TF::DARK_GRAY . "] " . TF::RESET;

    public function __construct()
    {
        parent::__construct("blocklog", "Toggle block inspect mode", "/blocklog", ["bl"]);
        $this->setPermission("blocklogger.use");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): void
    {
        if (!$sender instanceof Player) {
            $sender->sendMessage("Run this command in-game.");
            return;
        }

        if (!$sender->hasPermission("blocklogger.use")) {
            $sender->sendMessage(self::PREFIX . TF::RED . "You don't have permission to use this.");
            return;
        }

        $active = InspectSession::toggle($sender);

        if ($active) {
            $sender->sendMessage(self::PREFIX . TF::GREEN . "Inspect mode enabled. " . TF::GRAY . "Hold the wand and hit any block.");
            $sender->getInventory()->addItem(InspectWand::get());
        } else {
            $sender->sendMessage(self::PREFIX . TF::RED . "Inspect mode disabled.");
        }
    }
}
