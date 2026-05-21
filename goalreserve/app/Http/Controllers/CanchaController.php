<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use App\Http\Requests\StoreCanchaRequest;
use App\Models\TipoCancha;

class CanchaController extends Controller
{
    public function index()
    {
        $canchas = Cancha::all();

        return view('canchas.index', compact('canchas'));
    }

    /*public function create()
    {
        return view('canchas.create');
    }*/

    public function create()
    {
        $tipos = TipoCancha::all();

        return view('canchas.create', compact('tipos'));
    }

    public function store(StoreCanchaRequest $request)
    {
        Cancha::create($request->validated());

        return redirect()->route('canchas.index')
            ->with('success', 'Cancha creada correctamente');
    }


    public function show(Cancha $cancha)
    {
        return view('canchas.show', compact('cancha'));
    }

    /*public function edit(Cancha $cancha)
    {
        return view('canchas.edit', compact('cancha'));
    }*/
public function edit(Cancha $cancha)
    {
        $tipos = TipoCancha::all();

        return view('canchas.edit', compact(
            'cancha',
            'tipos'
        ));
    }

    public function update(StoreCanchaRequest $request, Cancha $cancha)
    {
        $cancha->update($request->validated());

        return redirect()->route('canchas.index')
            ->with('success', 'Cancha actualizada');
    }

    public function destroy(Cancha $cancha)
    {
        $cancha->delete();

        return redirect()->route('canchas.index')
            ->with('success', 'Cancha eliminada');
    }
}