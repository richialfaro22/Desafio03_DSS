@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between mb-4">

        <h1 class="text-2xl font-bold">
            Canchas
        </h1>

        <a href="{{ route('canchas.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded">

            Nueva Cancha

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
                <th class="p-2">Nombre</th>
                <th class="p-2">Tipo</th>
                <th class="p-2">Precio</th>
                <th class="p-2">Estado</th>
                <th class="p-2">Acciones</th>
            </tr>

        </thead>

        <tbody>

            @foreach($canchas as $cancha)

                <tr class="border-t">

                    <td class="p-2">
                        {{ $cancha->nombre }}
                    </td>

                    <td class="p-2">
                        {{ $cancha->tipoCancha->nombre ?? 'Sin tipo' }}
                    </td>

                    <td class="p-2">
                        ${{ $cancha->precio_hora }}
                    </td>

                    <td class="p-2">

                        @if($cancha->estado)

                            Disponible

                        @else

                            Mantenimiento

                        @endif

                    </td>

                    <td class="p-2 flex gap-2">

                        <a href="{{ route('canchas.show', $cancha) }}"
                           class="bg-blue-500 text-white px-3 py-1 rounded">

                            Ver

                        </a>

                        <a href="{{ route('canchas.edit', $cancha) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded">

                            Editar

                        </a>

                        <form action="{{ route('canchas.destroy', $cancha) }}"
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