<?php

namespace Dr1xyDev\AquaEconomy\event\money;

use Dr1xyDev\AquaEconomy\event\AquaEconomyEvent;
use Dr1xyDev\AquaEconomy\AquaEconomy;

class PayMoneyEvent extends AquaEconomyEvent
{
    public static $handlerList = null;

    private $payer;
    private $target;
    private $amount;

    public function __construct(AquaEconomy $plugin, $payer, $target, $amount)
    {
        parent::__construct($plugin, "PayCommand");
        $this->payer = $payer;
        $this->target = $target;
        $this->amount = $amount;
    }

    public function getPayer()
    {
        return $this->payer;
    }

    public function getTarget()
    {
        return $this->target;
    }

    public function getAmount()
    {
        return $this->amount;
    }
}
