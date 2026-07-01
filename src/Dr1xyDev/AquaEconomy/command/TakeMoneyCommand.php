<?php

namespace Dr1xyDev\AquaEconomy\command;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;
use pocketmine\Player;

use Dr1xyDev\AquaEconomy\AquaEconomy;

class TakeMoneyCommand extends Command
{
    private $plugin;

    public function __construct(AquaEconomy $plugin)
    {
        $desc = $plugin->getCommandMessage("takemoney");
        parent::__construct("takemoney", $desc["description"], $desc["usage"]);

        $this->setPermission("aquaeconomy.command.takemoney");

        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, $label, array $params): bool
    {
        if (!$this->plugin->isEnabled()) return false;
        if (!$this->testPermission($sender)) {
            return false;
        }

        $player = array_shift($params);
        $amount = array_shift($params);

        if (!is_numeric($amount)) {
            $sender->sendMessage(TextFormat::RED . "Usage: " . $this->getUsage());
            return true;
        }

        if (($p = $this->plugin->getServer()->getPlayer($player)) instanceof Player) {
            $player = $p->getName();
        }

        if ($amount < 0) {
            $sender->sendMessage($this->plugin->getMessage("takemoney-invalid-number", [$amount], $sender->getName()));
            return true;
        }

        $result = $this->plugin->reduceMoney($player, $amount, false, 'aquaeconomy.command.take');
        switch ($result) {
            case AquaEconomy::RET_INVALID:
                $sender->sendMessage($this->plugin->getMessage("takemoney-player-lack-of-money", [$player, $amount, $this->plugin->myMoney($player)], $sender->getName()));
                break;
            case AquaEconomy::RET_SUCCESS:
                $sender->sendMessage($this->plugin->getMessage("takemoney-took-money", [$player, $amount], $sender->getName()));

                if ($p instanceof Player) {
                    $p->sendMessage($this->plugin->getMessage("takemoney-money-taken", [$amount], $sender->getName()));
                }
                break;
            case AquaEconomy::RET_CANCELLED:
                $sender->sendMessage($this->plugin->getMessage("takemoney-failed", [], $sender->getName()));
                break;
            case AquaEconomy::RET_NO_ACCOUNT:
                $sender->sendMessage($this->plugin->getMessage("player-never-connected", [$player], $sender->getName()));
                break;
        }

        return true;
    }
}
