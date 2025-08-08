<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TemaController extends Controller
{
    public function ganti(Request $request)
    {
        session(['tema' => $request->tema]);
        return redirect()->back();

    }
}
