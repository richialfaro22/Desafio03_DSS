@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow max-w-lg">

    <h1 class="text-3xl font-bold mb-4">

        {{ $cancha->nombre }}

    </h1>

    <p class="mb-2">
        <strong>Tipo:</strong>
        {{ $cancha->tipo }}
    </p>

    <p class="mb-2">
        <strong>Precio:</strong>
        ${{ $cancha->precio_hora }}
    </p>

    <p class="mb-2">
        <strong>Estado:</strong>

        @if($cancha->estado)
            Disponible
        @else
            Mantenimiento
        @endif

    </p>

</div>

@endsection