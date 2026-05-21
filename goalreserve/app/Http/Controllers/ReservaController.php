<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\Cancha;
use App\Http\Requests\StoreReservaRequest;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with('cliente', 'cancha')->get();

        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $canchas = Cancha::all();

        return view('reservas.create', compact('clientes', 'canchas'));
    }

    public function store(StoreReservaRequest $request)
    {
        Reserva::create($request->validated());

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva creada correctamente');
    }

    public function show(Reserva $reserva)
    {
        return view('reservas.show', compact('reserva'));
    }

    public function edit(Reserva $reserva)
    {
        $clientes = Cliente::all();
        $canchas = Cancha::all();

        return view('reservas.edit', compact(
            'reserva',
            'clientes',
            'canchas'
        ));
    }

    public function update(StoreReservaRequest $request, Reserva $reserva)
    {
        $reserva->update($request->validated());

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva actualizada');
    }

    public function destroy(Reserva $reserva)
    {
        $reserva->delete();

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva eliminada');
    }
}