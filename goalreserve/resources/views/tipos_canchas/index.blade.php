@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between mb-4">

        <h1 class="text-2xl font-bold">

            Tipos de Cancha

        </h1>

        <a href="{{ route('tipos-canchas.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded">

            Nuevo Tipo

        </a>

    </div>

    <table class="w-full border">

        <thead class="bg-gray-200">

            <tr>

                <th class="p-2">Nombre</th>

            </tr>

        </thead>

        <tbody>

            @foreach($tipos as $tipo)

                <tr class="border-t">

                    <td class="p-2">

                        {{ $tipo->nombre }}

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection