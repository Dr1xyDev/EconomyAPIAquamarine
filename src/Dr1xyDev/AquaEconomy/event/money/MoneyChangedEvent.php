<?php

namespace Dr1xyDev\AquaEconomy\event\money;

use Dr1xyDev\AquaEconomy\event\AquaEconomyEvent;
use Dr1xyDev\AquaEconomy\AquaEconomy;

class MoneyChangedEvent extends AquaEconomyEvent
{
    public static $handlerList = null;

    private $username;
    private $newMoney;
    private $oldMoney = null;

    public function __construct(AquaEconomy $plugin, $username, $newMoney, $issuer, $oldMoney = null)
    {
        parent::__construct($plugin, $issuer);
        $this->username = $username;
        $this->newMoney = $newMoney;
        $this->oldMoney = $oldMoney;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getMoney()
    {
        return $this->newMoney;
    }

    public function getNewMoney()
    {
        return $this->newMoney;
    }

    public function getOldMoney()
    {
        return $this->oldMoney;
    }
}
