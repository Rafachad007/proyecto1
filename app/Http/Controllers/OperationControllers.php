<?php

namespace App\Http\Controllers;

class OperationControllers extends Controller
{
    public function addition(int $a, int $b)
    {
        return $a + $b;
    }
}
