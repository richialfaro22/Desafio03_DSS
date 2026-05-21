<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Reserva;
use App\Http\Requests\StorePagoRequest;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = Pago::with('reserva')->get();

        return view('pagos.index', compact('pagos'));
    }

    public function create()
    {
        $reservas = Reserva::all();

        return view('pagos.create', compact('reservas'));
    }

    public function store(StorePagoRequest $request)
    {
        Pago::create($request->validated());

        return redirect()->route('pagos.index')
            ->with('success', 'Pago registrado correctamente');
    }

    public function show(Pago $pago)
    {
        return view('pagos.show', compact('pago'));
    }

    public function edit(Pago $pago)
    {
        $reservas = Reserva::all();

        return view('pagos.edit', compact(
            'pago',
            'reservas'
        ));
    }

    public function update(StorePagoRequest $request, Pago $pago)
    {
        $pago->update($request->validated());

        return redirect()->route('pagos.index')
            ->with('success', 'Pago actualizado');
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();

        return redirect()->route('pagos.index')
            ->with('success', 'Pago eliminado');
    }
}