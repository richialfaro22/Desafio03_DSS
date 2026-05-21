@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between mb-4">

        <h1 class="text-2xl font-bold">

            Pagos

        </h1>

        <a href="{{ route('pagos.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded">

            Nuevo Pago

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

                <th class="p-2">Reserva</th>

                <th class="p-2">Monto</th>

                <th class="p-2">Método</th>

                <th class="p-2">Estado</th>

            </tr>

        </thead>

        <tbody>

            @foreach($pagos as $pago)

                <tr class="border-t">

                    <td class="p-2">

                        Reserva #{{ $pago->reserva->id }}

                    </td>

                    <td class="p-2">

                        ${{ $pago->monto }}

                    </td>

                    <td class="p-2">

                        {{ $pago->metodo_pago }}

                    </td>

                    <td class="p-2">

                        {{ $pago->estado_pago }}

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection