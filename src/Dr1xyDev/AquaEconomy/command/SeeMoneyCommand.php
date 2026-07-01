<?php

namespace Dr1xyDev\AquaEconomy\command;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;
use pocketmine\Player;

use Dr1xyDev\AquaEconomy\AquaEconomy;

class SeeMoneyCommand extends Command
{
    private $plugin;

    public function __construct(AquaEconomy $plugin)
    {
        $desc = $plugin->getCommandMessage("seemoney");
        parent::__construct("seemoney", $desc["description"], $desc["usage"]);

        $this->setPermission("aquaeconomy.command.seemoney");

        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, $label, array $params): bool
    {
        if (!$this->plugin->isEnabled()) return false;
        if (!$this->testPermission($sender)) {
            return false;
        }

        $player = array_shift($params);
        if ($player === null || trim($player) === "") {
            $sender->sendMessage(TextFormat::RED . "Usage: " . $this->getUsage());
            return true;
        }

        if (($p = $this->plugin->getServer()->getPlayer($player)) instanceof Player) {
            $player = $p->getName();
        }

        $money = $this->plugin->myMoney($player);
        if ($money !== false) {
            $sender->sendMessage($this->plugin->getMessage("seemoney-seemoney", [$player, $money], $sender->getName()));
        } else {
            $sender->sendMessage($this->plugin->getMessage("player-never-connected", [$player], $sender->getName()));
        }
        return true;
    }
}
