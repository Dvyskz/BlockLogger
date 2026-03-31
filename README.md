# BlockLogger

PocketMine-MP plugin that logs block placements, breaks and interactions to a SQLite database. Staff can inspect any block's history using an in-game wand.

## Features

- Logs `place`, `break` and `interact` actions per block
- SQLite storage — no external database required
- Inspect wand — hit any block to query its history in chat
- Last 10 entries per block, sorted by most recent

## Usage

| Command | Alias | Description |
|---|---|---|
| `/blocklog` | `/bl` | Toggle inspect mode and receive the wand |

Once inspect mode is active, hitting any block prints its log directly in chat:

```
--- BlockLogger @ (120, 64, -88) ---
Dvyskz   placed  Stone     - 2m ago
sxvape   broke   Stone     - 5m ago
Dvyskz   placed  Stone     - 1h ago
```

## Permissions

| Node | Default | Description |
|---|---|---|
| `blocklogger.use` | op | Access to `/blocklog` |

## How it works

The plugin hooks into `BlockBreakEvent`, `BlockPlaceEvent` and `PlayerInteractEvent`. Every action is written to a local `logs.db` SQLite file inside the plugin's data folder. On inspect, the wand queries the 10 most recent entries for the target block's coordinates and world, then formats them directly into the player's chat.
