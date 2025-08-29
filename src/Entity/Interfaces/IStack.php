<?php

namespace App\Interface;

interface IStack
{
    public function Pop();
    public function Push($elt) : void;
    public function ShowAll() : array;
}