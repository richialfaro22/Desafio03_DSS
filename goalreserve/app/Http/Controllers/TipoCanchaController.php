<?php

namespace App\Http\Controllers;

use App\Models\TipoCancha;
use App\Http\Requests\StoreTipoCanchaRequest;

class TipoCanchaController extends Controller
{
    public function index()
    {
        $tipos = TipoCancha::all();

        return view('tipos_canchas.index', compact('tipos'));
    }

    public function create()
    {
        return view('tipos_canchas.create');
    }

    public function store(StoreTipoCanchaRequest $request)
    {
        TipoCancha::create($request->validated());

        return redirect()->route('tipos-canchas.index')
            ->with('success', 'Tipo creado correctamente');
    }
}