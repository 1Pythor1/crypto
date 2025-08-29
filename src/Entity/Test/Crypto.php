<?php

namespace App\Entity\Test;

use App\Entity\Enums\ECrypto;
use App\Interface\IStack;

class Crypto
{
    private int $_value;
    private ECrypto $_name;

    private IStack $_log;

    public function __construct(IStack $log, ECrypto $name, int $value = 0)
    {
        $this->_value = $value;
        $this->_log = $log;
        $this->_name = $name;
    }

    public function SetValue(int $value) : void 
    {
         $this->_value = $value;
         $this->_log->Push($value);

    }
    public function GetValue() : int { return $this->_value; }

    public function GetName() : ECrypto { return $this->_name; }

    public function PopLog() { return $this->_log->Pop(); }

    public function ShowLog() : array { return $this->_log->ShowAll(); }
}
