<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CalculatriceService;

class SommeController extends Controller
{
    public function show($x, $y)
    {
        $claculatrice = new CalculatriceService();
        $result = $claculatrice->addition($x, $y);
        return view('somme', ["x" => $x, "y" => $y, "reslut" => $result]);
    }
}
