@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow max-w-lg">

    <h1 class="text-2xl font-bold mb-4">
        Nueva Reserva
    </h1>

    <form action="{{ route('reservas.store') }}"
          method="POST">

        @csrf

        <div class="mb-4">

            <label>Cliente</label>

            <select name="cliente_id"
                    class="w-full border p-2 rounded">

                @foreach($clientes as $cliente)

                    <option value="{{ $cliente->id }}">

                        {{ $cliente->nombre }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label>Cancha</label>

            <select name="cancha_id"
                    class="w-full border p-2 rounded">

                @foreach($canchas as $cancha)

                    <option value="{{ $cancha->id }}">

                        {{ $cancha->nombre }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label>Fecha</label>

            <input type="date"
                   name="fecha"
                   class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>Hora Inicio</label>

            <input type="time"
                   name="hora_inicio"
                   class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>Hora Fin</label>

            <input type="time"
                   name="hora_fin"
                   class="w-full border p-2 rounded">

        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">

            Guardar Reserva

        </button>

    </form>

</div>

@endsection