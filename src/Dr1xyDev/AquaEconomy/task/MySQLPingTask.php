<?php

namespace Dr1xyDev\AquaEconomy\task;

use Dr1xyDev\AquaEconomy\AquaEconomy;
use pocketmine\scheduler\Task;

class MySQLPingTask extends Task
{
    private $mysql;
    private $plugin;

    public function __construct(AquaEconomy $plugin, \mysqli $mysql)
    {
        $this->plugin = $plugin;
        $this->mysql = $mysql;
    }

    public function onRun(int $currentTick): void
    {
        if (!$this->mysql->ping()) {
            $this->plugin->openProvider();
        }
    }
}
