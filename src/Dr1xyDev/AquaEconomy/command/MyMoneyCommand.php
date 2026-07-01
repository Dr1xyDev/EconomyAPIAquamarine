<?php

namespace Dr1xyDev\AquaEconomy\command;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;
use pocketmine\Player;

use Dr1xyDev\AquaEconomy\AquaEconomy;

class MyMoneyCommand extends Command{

    private $plugin;

    public function __construct(AquaEconomy $plugin){
        $desc = $plugin->getCommandMessage("mymoney");
        parent::__construct("mymoney", $desc["description"], $desc["usage"]);

        $this->setPermission("aquaeconomy.command.mymoney");

        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, $label, array $params): bool{
        if(!$this->plugin->isEnabled()) return false;
        if(!$this->testPermission($sender)){
            return false;
        }

        if($sender instanceof Player){
            $money = $this->plugin->myMoney($sender);
            $sender->sendMessage($this->plugin->getMessage("mymoney-mymoney", [$money]));
            return true;
        }
        $sender->sendMessage(TextFormat::RED."Please run this command in-game.");
        return true;
    }
}
