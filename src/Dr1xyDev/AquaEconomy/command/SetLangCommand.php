<?php

namespace Dr1xyDev\AquaEconomy\command;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;

use Dr1xyDev\AquaEconomy\AquaEconomy;

class SetLangCommand extends Command
{
    private $plugin;

    public function __construct(AquaEconomy $plugin)
    {
        $desc = $plugin->getCommandMessage("setlang");
        parent::__construct("setlang", $desc["description"], $desc["usage"]);

        $this->setPermission("aquaeconomy.command.setlang");

        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, $label, array $params): bool
    {
        if (!$this->plugin->isEnabled()) return false;
        if (!$this->testPermission($sender)) {
            return false;
        }

        $lang = array_shift($params);
        if ($lang === null || trim($lang) === "") {
            $sender->sendMessage(TextFormat::RED . "Usage: " . $this->getUsage());
            return true;
        }

        if ($this->plugin->setPlayerLanguage($sender->getName(), $lang)) {
            $sender->sendMessage($this->plugin->getMessage("language-set", [$lang], $sender->getName()));
        } else {
            $sender->sendMessage(TextFormat::RED . "There is no language such as $lang");
        }
        return true;
    }
}
