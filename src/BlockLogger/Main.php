<?php

declare(strict_types=1);

namespace BlockLogger;

use BlockLogger\command\BlockLogCommand;
use BlockLogger\database\Database;
use BlockLogger\listener\BlockLoggerListener;
use pocketmine\plugin\PluginBase;

class Main extends PluginBase
{
    private static Main $instance;
    private Database $database;

    protected function onEnable(): void
    {
        self::$instance = $this;

        $this->database = new Database($this->getDataFolder() . "logs.db");

        $this->getServer()->getPluginManager()->registerEvents(new BlockLoggerListener(), $this);
        $this->getServer()->getCommandMap()->register("BlockLogger", new BlockLogCommand());
    }

    protected function onDisable(): void
    {
        $this->database->close();
    }

    public static function getInstance(): Main
    {
        return self::$instance;
    }

    public function getDatabase(): Database
    {
        return $this->database;
    }
}
