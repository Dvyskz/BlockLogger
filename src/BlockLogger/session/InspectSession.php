<?php

declare(strict_types=1);

namespace BlockLogger\session;

use pocketmine\player\Player;
use pocketmine\utils\TextFormat as TF;

class InspectSession
{
    private static array $inspecting = [];

    private const PREFIX = TF::DARK_GRAY . "[" . TF::GOLD . "BlockLog" . TF::DARK_GRAY . "] " . TF::RESET;

    public static function toggle(Player $player): bool
    {
        $name = $player->getName();

        if (isset(self::$inspecting[$name])) {
            unset(self::$inspecting[$name]);
            return false;
        }

        self::$inspecting[$name] = true;
        return true;
    }

    public static function isInspecting(string $name): bool
    {
        return isset(self::$inspecting[$name]);
    }

    public static function sendLogs(Player $player, array $logs, int $x, int $y, int $z): void
    {
        if (empty($logs)) {
            $player->sendMessage(self::PREFIX . TF::GRAY . "No logs found at " . TF::WHITE . "($x, $y, $z)");
            return;
        }

        $player->sendMessage(self::PREFIX . TF::DARK_GRAY . "(" . TF::YELLOW . "$x, $y, $z" . TF::DARK_GRAY . ") " . TF::GRAY . "— last " . count($logs) . " entries");

        foreach ($logs as $log) {
            $time   = self::formatTime(time() - $log["time"]);
            $action = match($log["action"]) {
                "place"    => TF::GREEN  . "placed",
                "break"    => TF::RED    . "broke",
                "interact" => TF::YELLOW . "opened",
                default    => TF::GRAY   . $log["action"]
            };

            $player->sendMessage(
                TF::DARK_GRAY . " › " .
                TF::AQUA . $log["player"] .
                TF::GRAY . " $action " .
                TF::WHITE . $log["block"] .
                TF::DARK_GRAY . " - " .
                TF::GRAY . $time . " ago"
            );
        }
    }

    private static function formatTime(int $seconds): string
    {
        if ($seconds < 60)    return "{$seconds}s";
        if ($seconds < 3600)  return floor($seconds / 60) . "m";
        if ($seconds < 86400) return floor($seconds / 3600) . "h";
        return floor($seconds / 86400) . "d";
    }
}
