<?php

namespace Dr1xyDev\AquaEconomy\event;

use pocketmine\event\plugin\PluginEvent;
use pocketmine\event\Cancellable;

use Dr1xyDev\AquaEconomy\AquaEconomy;

abstract class AquaEconomyEvent extends PluginEvent implements Cancellable
{
    public static $handlerList = null;

    private $issuer;

    public function __construct(AquaEconomy $plugin, $issuer)
    {
        parent::__construct($plugin);
        $this->issuer = $issuer;
    }

    public function getIssuer()
    {
        return $this->issuer;
    }
}
