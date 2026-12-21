<?php

namespace App\Http\Controllers;

use App\Services\CalculatriceService;

class SommeController extends Controller
{
    public function show($x, $y)
    {
        $calculatrice = new CalculatriceService();
        $result = $calculatrice->addition($x, $y);
        return view('somme', ["x" => $x, "y" => $y, "result" => $result]);
    }
}
