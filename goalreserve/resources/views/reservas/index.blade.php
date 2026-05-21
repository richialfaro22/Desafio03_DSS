@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between mb-4">

        <h1 class="text-2xl font-bold">
            Reservas
        </h1>

        <a href="{{ route('reservas.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded">

            Nueva Reserva

        </a>

    </div>

    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">

            {{ session('success') }}

        </div>

    @endif

    <table class="w-full border">

        <thead class="bg-gray-200">

            <tr>

                <th class="p-2">Cliente</th>

                <th class="p-2">Cancha</th>

                <th class="p-2">Fecha</th>

                <th class="p-2">Horario</th>

                <th class="p-2">Estado</th>

                <th class="p-2">Acciones</th>

            </tr>

        </thead>

        <tbody>

            @foreach($reservas as $reserva)

                <tr class="border-t">

                    <td class="p-2">
                        {{ $reserva->cliente->nombre }}
                    </td>

                    <td class="p-2">
                        {{ $reserva->cancha->nombre }}
                    </td>

                    <td class="p-2">
                        {{ $reserva->fecha }}
                    </td>

                    <td class="p-2">

                        {{ $reserva->hora_inicio }}
                        -
                        {{ $reserva->hora_fin }}

                    </td>

                    <td class="p-2">
                        {{ $reserva->estado }}
                    </td>

                    <td class="p-2 flex gap-2">

                        <a href="{{ route('reservas.show', $reserva) }}"
                           class="bg-blue-500 text-white px-3 py-1 rounded">

                            Ver

                        </a>

                        <a href="{{ route('reservas.edit', $reserva) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded">

                            Editar

                        </a>

                        <form action="{{ route('reservas.destroy', $reserva) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 text-white px-3 py-1 rounded">

                                Eliminar

                            </button>

                        </form>

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection