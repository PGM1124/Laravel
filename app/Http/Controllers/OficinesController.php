<?php

namespace App\Http\Controllers;

use App\Models\Oficina;
use Illuminate\Http\Request;

class OficinesController extends Controller
{
    public function index()
    {
        $oficines = Oficina::withCount('empleats')->orderBy('nom')->get();

        return view('oficines.index', compact('oficines'));
    }
}
