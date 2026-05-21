@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow max-w-lg">

    <h1 class="text-2xl font-bold mb-4">
        Editar Cancha
    </h1>

    <form action="{{ route('canchas.update', $cancha) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label>Nombre</label>

            <input type="text"
                   name="nombre"
                   value="{{ $cancha->nombre }}"
                   class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>Tipo</label>

            <div class="mb-4">

    <label>Tipo de Cancha</label>

    <select name="tipo_cancha_id"
            class="w-full border p-2 rounded">

        @foreach($tipos as $tipo)

            <option value="{{ $tipo->id }}"
                {{ $cancha->tipo_cancha_id == $tipo->id ? 'selected' : '' }}>

                {{ $tipo->nombre }}

            </option>

        @endforeach

    </select>

</div>

        </div>

        <div class="mb-4">

            <label>Precio</label>

            <input type="number"
                   step="0.01"
                   name="precio_hora"
                   value="{{ $cancha->precio_hora }}"
                   class="w-full border p-2 rounded">

        </div>

        <button class="bg-yellow-500 text-white px-4 py-2 rounded">

            Actualizar

        </button>

    </form>

</div>

@endsection