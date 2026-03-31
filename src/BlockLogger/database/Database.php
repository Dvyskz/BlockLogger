<?php

declare(strict_types=1);

namespace BlockLogger\database;

use SQLite3;

class Database
{
    private SQLite3 $db;

    public function __construct(string $path)
    {
        $this->db = new SQLite3($path);
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS logs (
                id        INTEGER PRIMARY KEY AUTOINCREMENT,
                player    TEXT    NOT NULL,
                action    TEXT    NOT NULL,
                block     TEXT    NOT NULL,
                x         INTEGER NOT NULL,
                y         INTEGER NOT NULL,
                z         INTEGER NOT NULL,
                world     TEXT    NOT NULL,
                time      INTEGER NOT NULL
            )
        ");
    }

    public function log(string $player, string $action, string $block, int $x, int $y, int $z, string $world): void
    {
        $stmt = $this->db->prepare("INSERT INTO logs (player, action, block, x, y, z, world, time) VALUES (:player, :action, :block, :x, :y, :z, :world, :time)");
        $stmt->bindValue(":player", $player);
        $stmt->bindValue(":action", $action);
        $stmt->bindValue(":block", $block);
        $stmt->bindValue(":x", $x);
        $stmt->bindValue(":y", $y);
        $stmt->bindValue(":z", $z);
        $stmt->bindValue(":world", $world);
        $stmt->bindValue(":time", time());
        $stmt->execute();
    }

    public function getLogs(int $x, int $y, int $z, string $world): array
    {
        $stmt = $this->db->prepare("SELECT * FROM logs WHERE x = :x AND y = :y AND z = :z AND world = :world ORDER BY time DESC LIMIT 10");
        $stmt->bindValue(":x", $x);
        $stmt->bindValue(":y", $y);
        $stmt->bindValue(":z", $z);
        $stmt->bindValue(":world", $world);

        $result = $stmt->execute();
        $rows   = [];

        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $rows[] = $row;
        }

        return $rows;
    }

    public function close(): void
    {
        $this->db->close();
    }
}
