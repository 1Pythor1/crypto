<?php

namespace App\Utils;

use App\Interface\IStack;


class Stack implements IStack
{
    private ?StackChain $_start = null;
    public const int SIZE = 10;
    private int $_size = 0;

    public function Pop()
    {
        $value = $this->_start->GetValue();

        $this->_start = $this->_start->GetNext();

        return $value;
    }

    public function Push($elt) : void
    {
        $func = [
            function()
            { 
                $this->Pop();
            },
            function()
            {
                $this->_size++;
            }
        ];

        if($this->_size == 0)
        {
            $this->_start = new StackChain($elt);
            $this->_size++;
            return;
        }

        $current = $this->_start;

        while($current->GetNext() != null)
            $current = $current->GetNext();
        
        $func[$this->_size < self::SIZE]();
        $current->SetNext($elt);
    }
    public function ShowAll() : array
    {
        if($this->_size == 0) return [null]; 
        $tab = [];

        $current = $this->_start;

        while($current != null)
        {
            array_push($tab, $current->GetValue());
            $current = $current->GetNext();  
        }

        return $tab;
    }
}