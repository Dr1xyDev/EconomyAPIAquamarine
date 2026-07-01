<?php

namespace Dr1xyDev\AquaEconomy\event\money;

use Dr1xyDev\AquaEconomy\event\AquaEconomyEvent;
use Dr1xyDev\AquaEconomy\AquaEconomy;

class SetMoneyEvent extends AquaEconomyEvent
{
    public static $handlerList = null;

    private $username;
    private $money;

    public function __construct(AquaEconomy $plugin, $username, $money, $issuer)
    {
        parent::__construct($plugin, $issuer);
        $this->username = $username;
        $this->money = $money;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getMoney()
    {
        return $this->money;
    }
}
