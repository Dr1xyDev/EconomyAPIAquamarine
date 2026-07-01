<?php

namespace Dr1xyDev\AquaEconomy\event\money;

use Dr1xyDev\AquaEconomy\event\AquaEconomyEvent;
use Dr1xyDev\AquaEconomy\AquaEconomy;

class ReduceMoneyEvent extends AquaEconomyEvent
{
    public static $handlerList = null;

    private $username;
    private $amount;

    public function __construct(AquaEconomy $plugin, $username, $amount, $issuer)
    {
        parent::__construct($plugin, $issuer);
        $this->username = $username;
        $this->amount = $amount;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getAmount()
    {
        return $this->amount;
    }
}
