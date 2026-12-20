<?php

namespace App\Http\Controllers;



class SommeController extends Controller
{
    public function show($x, $y)
    {
        $result = $x + $y;
        return view('somme', ["x" => $x, "y" => $y, "result" => $result]);
    }
}
