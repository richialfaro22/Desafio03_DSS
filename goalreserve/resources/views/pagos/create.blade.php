@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow max-w-lg">

    <h1 class="text-2xl font-bold mb-4">

        Nuevo Pago

    </h1>

    <form action="{{ route('pagos.store') }}"
          method="POST">

        @csrf

        <div class="mb-4">

            <label>Reserva</label>

            <select name="reserva_id"
                    class="w-full border p-2 rounded">

                @foreach($reservas as $reserva)

                    <option value="{{ $reserva->id }}">

                        Reserva #{{ $reserva->id }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label>Monto</label>

            <input type="number"
                   step="0.01"
                   name="monto"
                   class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>Método de Pago</label>

            <select name="metodo_pago"
                    class="w-full border p-2 rounded">

                <option value="Efectivo">
                    Efectivo
                </option>

                <option value="Tarjeta">
                    Tarjeta
                </option>

                <option value="Transferencia">
                    Transferencia
                </option>

            </select>

        </div>

        <div class="mb-4">

            <label>Estado</label>

            <select name="estado_pago"
                    class="w-full border p-2 rounded">

                <option value="Pendiente">
                    Pendiente
                </option>

                <option value="Pagado">
                    Pagado
                </option>

            </select>

        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">

            Guardar Pago

        </button>

    </form>

</div>

@endsection