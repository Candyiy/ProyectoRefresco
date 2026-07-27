<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Refrescos</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-950 text-white">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 border-r border-gray-800 p-6">

        <h1 class="text-3xl font-bold text-cyan-400 mb-10">
            Mapocho
        </h1>

        <nav class="space-y-3">

            <a href="{{ route('ofertas.index') }}" class="block bg-cyan-500 text-white px-4 py-3 rounded-lg">
                Inicio
            </a>

            <a href="{{ route('productos.index') }}" class="block hover:bg-gray-800 px-4 py-3 rounded-lg">
                Productos
            </a>

            <a href="{{ route('preventas.index') }}" class="block hover:bg-gray-800 px-4 py-3 rounded-lg">
                Preventas
            </a>

            <a href="{{ route('clientes.index') }}" class="block hover:bg-gray-800 px-4 py-3 rounded-lg">
                Clientes
            </a>

            <a href="#" class="block hover:bg-gray-800 px-4 py-3 rounded-lg">
                Reportes
            </a>

        </nav>

    </aside>

    <!-- Contenido -->
    <main class="flex-1 p-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">

            <h2 class="text-3xl font-bold">
                Catálogo de Refrescos
            </h2>

            <input
                type="text"
                placeholder="Buscar..."
                class="bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 w-72 outline-none focus:border-cyan-500">

        </div>

        <!-- Productos -->

        <div class="grid grid-cols-1 gap-6 mt-6">

            <div class="col-span-2 bg-[#161b22] border border-[#262b33] rounded-xl h-[800px]">
                @yield('content')
            </div>


            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                <!-- Producto -->
                <div class="bg-gray-900 rounded-xl overflow-hidden shadow-lg hover:shadow-cyan-500/30 transition">

                    <img
                        src="https://images.unsplash.com/photo-1629203851122-3726ecdf080e"
                        class="w-full h-48 object-cover">

                    <div class="p-5">

                        <h3 class="text-xl font-bold">
                            Coca Cola
                        </h3>

                        <p class="text-gray-400 mt-2">
                            Botella 2 Litros
                        </p>

                        <div class="flex justify-between items-center mt-5">

                            <span class="text-cyan-400 text-xl font-bold">
                                Bs. 12
                            </span>

                            <button class="bg-cyan-500 hover:bg-cyan-600 px-4 py-2 rounded-lg">
                                Agregar
                            </button>

                        </div>

                    </div>

                </div>

                <!-- Producto -->

                <div class="bg-gray-900 rounded-xl overflow-hidden shadow-lg hover:shadow-red-500/30 transition">

                    <img
                        src="https://images.unsplash.com/photo-1581006852262-e4307cf6283a"
                        class="w-full h-48 object-cover">

                    <div class="p-5">

                        <h3 class="text-xl font-bold">
                            Pepsi
                        </h3>

                        <p class="text-gray-400 mt-2">
                            Botella 2 Litros
                        </p>

                        <div class="flex justify-between items-center mt-5">

                            <span class="text-red-400 text-xl font-bold">
                                Bs. 11
                            </span>

                            <button class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg">
                                Agregar
                            </button>

                        </div>

                    </div>

                </div>

                <!-- Producto -->

                <div class="bg-gray-900 rounded-xl overflow-hidden shadow-lg hover:shadow-orange-500/30 transition">

                    <img
                        src="https://images.unsplash.com/photo-1610873167013-2dd675d30ef4"
                        class="w-full h-48 object-cover">

                    <div class="p-5">

                        <h3 class="text-xl font-bold">
                            Fanta
                        </h3>

                        <p class="text-gray-400 mt-2">
                            Botella 2 Litros
                        </p>

                        <div class="flex justify-between items-center mt-5">

                            <span class="text-orange-400 text-xl font-bold">
                                Bs. 10
                            </span>

                            <button class="bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-lg">
                                Agregar
                            </button>

                        </div>

                    </div>

                </div>

                <!-- Producto -->

                <div class="bg-gray-900 rounded-xl overflow-hidden shadow-lg hover:shadow-green-500/30 transition">

                    <img
                        src="https://images.unsplash.com/photo-1603569283847-aa295f0d016a"
                        class="w-full h-48 object-cover">

                    <div class="p-5">

                        <h3 class="text-xl font-bold">
                            Sprite
                        </h3>

                        <p class="text-gray-400 mt-2">
                            Botella 2 Litros
                        </p>

                        <div class="flex justify-between items-center mt-5">

                            <span class="text-green-400 text-xl font-bold">
                                Bs. 10
                            </span>

                            <button class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded-lg">
                                Agregar
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </main>

    <!-- Panel Derecho -->

    <aside class="w-80 bg-gray-900 border-l border-gray-800 p-6">

        <h2 class="text-2xl font-bold mb-6">
            🛒 Carrito
        </h2>

        <div class="space-y-4">

            <div class="flex justify-between">

                <span>Coca Cola</span>
                <span>Bs.12</span>

            </div>

            <div class="flex justify-between">

                <span>Sprite</span>
                <span>Bs.10</span>

            </div>

            <hr class="border-gray-700">

            <div class="flex justify-between text-xl font-bold">

                <span>Total</span>
                <span class="text-cyan-400">
                    Bs.22
                </span>

            </div>

            <button class="w-full mt-6 bg-cyan-500 hover:bg-cyan-600 py-3 rounded-lg font-bold">
                Finalizar Venta
            </button>

        </div>

    </aside>

</div>

</body>
</html>