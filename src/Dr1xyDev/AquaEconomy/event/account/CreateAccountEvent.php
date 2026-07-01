<?php

namespace Dr1xyDev\AquaEconomy\event\account;

use Dr1xyDev\AquaEconomy\event\AquaEconomyEvent;
use Dr1xyDev\AquaEconomy\AquaEconomy;

class CreateAccountEvent extends AquaEconomyEvent
{
    public static $handlerList = null;

    private $username;
    private $defaultMoney;

    public function __construct(AquaEconomy $plugin, $username, $defaultMoney, $issuer)
    {
        parent::__construct($plugin, $issuer);
        $this->username = $username;
        $this->defaultMoney = $defaultMoney;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function setDefaultMoney($money)
    {
        $this->defaultMoney = $money;
    }

    public function getDefaultMoney()
    {
        return $this->defaultMoney;
    }
}
