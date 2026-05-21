@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between mb-4">

        <h1 class="text-2xl font-bold">
            Clientes
        </h1>

        <a href="{{ route('clientes.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded">

            Nuevo Cliente

        </a>
    </div>

    <table class="w-full border">

        <thead class="bg-gray-200">

            <tr>
                <th class="p-2">Nombre</th>
                <th class="p-2">Teléfono</th>
                <th class="p-2">Correo</th>
            </tr>

        </thead>

        <tbody>

            @foreach($clientes as $cliente)

                <tr class="border-t">

                    <td class="p-2">
                        {{ $cliente->nombre }}
                    </td>

                    <td class="p-2">
                        {{ $cliente->telefono }}
                    </td>

                    <td class="p-2">
                        {{ $cliente->correo }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection