<?php

namespace Dr1xyDev\AquaEconomy\task;

use Dr1xyDev\AquaEconomy\AquaEconomy;

use pocketmine\scheduler\Task;

class SaveTask extends Task
{
    private $plugin;

    public function __construct(AquaEconomy $plugin)
    {
        $this->plugin = $plugin;
    }

    public function onRun(int $currentTick): void
    {
        $this->plugin->saveAll();
    }
}
