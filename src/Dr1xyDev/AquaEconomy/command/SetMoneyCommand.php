<?php

namespace Dr1xyDev\AquaEconomy\command;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;
use pocketmine\Player;

use Dr1xyDev\AquaEconomy\AquaEconomy;

class SetMoneyCommand extends Command
{
    private $plugin;

    public function __construct(AquaEconomy $plugin)
    {
        $desc = $plugin->getCommandMessage("setmoney");
        parent::__construct("setmoney", $desc["description"], $desc["usage"]);

        $this->setPermission("aquaeconomy.command.setmoney");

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

        $result = $this->plugin->setMoney($player, $amount, false, 'aquaeconomy.command.set');
        switch ($result) {
            case AquaEconomy::RET_INVALID:
                $sender->sendMessage($this->plugin->getMessage("setmoney-invalid-number", [$amount], $sender->getName()));
                break;
            case AquaEconomy::RET_NO_ACCOUNT:
                $sender->sendMessage($this->plugin->getMessage("player-never-connected", [$player], $sender->getName()));
                break;
            case AquaEconomy::RET_CANCELLED:
                $sender->sendMessage($this->plugin->getMessage("setmoney-failed", [], $sender->getName()));
                break;
            case AquaEconomy::RET_SUCCESS:
                $sender->sendMessage($this->plugin->getMessage("setmoney-setmoney", [$player, $amount], $sender->getName()));

                if ($p instanceof Player) {
                    $p->sendMessage($this->plugin->getMessage("setmoney-set", [$amount], $p->getName()));
                }
                break;
            default:
                $sender->sendMessage("WTF");
        }
        return true;
    }
}
