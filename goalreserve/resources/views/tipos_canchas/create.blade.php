@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow max-w-lg">

    <h1 class="text-2xl font-bold mb-4">

        Nuevo Tipo de Cancha

    </h1>

    <form action="{{ route('tipos-canchas.store') }}"
          method="POST">

        @csrf

        <div class="mb-4">

            <label>Nombre</label>

            <input type="text"
                   name="nombre"
                   class="w-full border p-2 rounded">

        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">

            Guardar

        </button>

    </form>

</div>

@endsection