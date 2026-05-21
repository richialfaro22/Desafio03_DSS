<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>GoalReserve</title>

    @vite('resources/css/app.css')

</head>
<body class="bg-gray-100">

    <nav class="bg-green-700 text-white p-4">
        <div class="container mx-auto flex gap-6">
            <a href="/" class="font-bold">Champions league Reserve</a>

            <a href="/clientes">Clientes</a>

            <a href="/canchas">Canchas</a>

            <a href="/reservas">Reservas</a>

            <a href="/tipos-canchas">Tipos Cancha</a>

            <a href="/pagos">Pagos</a>
        </div>
    </nav>

    <div class="container mx-auto mt-6">

        @yield('content')

    </div>

</body>
</html>