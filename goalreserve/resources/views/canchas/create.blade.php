@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow max-w-lg">

    <h1 class="text-2xl font-bold mb-4">
        Nueva Cancha
    </h1>

    <form action="{{ route('canchas.store') }}"
          method="POST">

        @csrf

        <div class="mb-4">

            <label>Nombre</label>

            <input type="text"
                   name="nombre"
                   class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>Tipo</label>

            <div class="mb-4">

    <label>Tipo de Cancha</label>

    <select name="tipo_cancha_id"
            class="w-full border p-2 rounded">

        @foreach($tipos as $tipo)

            <option value="{{ $tipo->id }}">

                {{ $tipo->nombre }}

            </option>

        @endforeach

    </select>

</div>
        </div>

        <div class="mb-4">

            <label>Precio por Hora</label>

            <input type="number"
                   step="0.01"
                   name="precio_hora"
                   class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>Estado</label>

            <select name="estado"
                    class="w-full border p-2 rounded">

                <option value="1">
                    Disponible
                </option>

                <option value="0">
                    Mantenimiento
                </option>

            </select>

        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">

            Guardar

        </button>

    </form>

</div>

@endsection