<?php

namespace App\Utils;

use App\Interface\IStack;


class StackChain
{
    private $_value;
    private ?StackChain $_next = null;

    public function __construct($value)
    {
        $this->_value = $value;
    }

    public function GetValue() { return $this->_value; }

    public function SetNext($value) : void { $this->_next = new StackChain($value); }
    public function GetNext() { return $this->_next; }
}