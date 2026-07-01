<?php

namespace Dr1xyDev\AquaEconomy\command;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;

use Dr1xyDev\AquaEconomy\AquaEconomy;
use Dr1xyDev\AquaEconomy\task\SortTask;

class TopMoneyCommand extends Command
{
    private $plugin;

    public function __construct(AquaEconomy $plugin)
    {
        $desc = $plugin->getCommandMessage("topmoney");
        parent::__construct("topmoney", $desc["description"], $desc["usage"]);

        $this->setPermission("aquaeconomy.command.topmoney");

        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, $label, array $params): bool
    {
        if (!$this->plugin->isEnabled()) return false;
        if (!$this->testPermission($sender)) return false;

        $page = isset($params[0]) ? (int)$params[0] : 1;
        if ($page < 1) $page = 1;

        $server = $this->plugin->getServer();

        $banned = [];
        foreach ($server->getNameBans()->getEntries() as $name => $entry) {
            if ($this->plugin->accountExists($name)) {
                $banned[$name] = true;
            }
        }
        $ops = [];
        foreach ($server->getOps()->getAll() as $opName => $opVal) {
            if ($this->plugin->accountExists($opName)) {
                $ops[$opName] = true;
            }
        }

        $task = new SortTask(
            $sender->getName(),
            (bool)$this->plugin->getConfig()->get("add-op-at-rank"),
            $page,
            $ops,
            $banned,
            $this->plugin->getAllMoney()
        );
        $server->getScheduler()->scheduleAsyncTask($task);
        return true;
    }
}
