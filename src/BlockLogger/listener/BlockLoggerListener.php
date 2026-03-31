<?php

declare(strict_types=1);

namespace BlockLogger\listener;

use BlockLogger\database\Database;
use BlockLogger\Main;
use BlockLogger\session\InspectSession;
use BlockLogger\utils\InspectWand;
use pocketmine\block\Door;
use pocketmine\block\TrapDoor;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\Listener;

class BlockLoggerListener implements Listener
{
    private Database $db;

    public function __construct()
    {
        $this->db = Main::getInstance()->getDatabase();
    }

    public function onBreak(BlockBreakEvent $event): void
    {
        $player = $event->getPlayer();
        $block  = $event->getBlock();
        $pos    = $block->getPosition();

        if (InspectSession::isInspecting($player->getName())) {
            if (!InspectWand::isHolding($player)) return;

            $logs = $this->db->getLogs($pos->getFloorX(), $pos->getFloorY(), $pos->getFloorZ(), $pos->getWorld()->getFolderName());
            InspectSession::sendLogs($player, $logs, $pos->getFloorX(), $pos->getFloorY(), $pos->getFloorZ());
            $event->cancel();
            return;
        }

        $this->db->log(
            $player->getName(),
            "break",
            $block->getName(),
            $pos->getFloorX(),
            $pos->getFloorY(),
            $pos->getFloorZ(),
            $pos->getWorld()->getFolderName()
        );
    }

    public function onPlace(BlockPlaceEvent $event): void
    {
        $player = $event->getPlayer();

        foreach ($event->getTransaction()->getBlocks() as [$x, $y, $z, $block]) {
            $this->db->log(
                $player->getName(),
                "place",
                $block->getName(),
                $x, $y, $z,
                $player->getWorld()->getFolderName()
            );
        }
    }

    public function onInteract(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $block  = $event->getBlock();
        $pos    = $block->getPosition();

        if (!($block instanceof Door) && !($block instanceof TrapDoor) && $pos->getWorld()->getTile($pos) === null) {
            return;
        }

        if (InspectSession::isInspecting($player->getName())) {
            if (!InspectWand::isHolding($player)) return;

            $logs = $this->db->getLogs($pos->getFloorX(), $pos->getFloorY(), $pos->getFloorZ(), $pos->getWorld()->getFolderName());
            InspectSession::sendLogs($player, $logs, $pos->getFloorX(), $pos->getFloorY(), $pos->getFloorZ());
            $event->cancel();
            return;
        }

        $this->db->log(
            $player->getName(),
            "interact",
            $block->getName(),
            $pos->getFloorX(),
            $pos->getFloorY(),
            $pos->getFloorZ(),
            $pos->getWorld()->getFolderName()
        );
    }
}
