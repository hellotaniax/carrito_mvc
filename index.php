<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <script src="css/config.js"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 flex items-center justify-center p-4">

    <!-- Background pattern -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <svg class="absolute top-0 right-0 w-96 h-96 text-brand-100 opacity-40" viewBox="0 0 400 400" fill="currentColor">
            <circle cx="350" cy="50" r="180" opacity="0.3"/>
        </svg>
        <svg class="absolute bottom-0 left-0 w-72 h-72 text-brand-200 opacity-30" viewBox="0 0 300 300" fill="currentColor">
            <circle cx="50" cy="250" r="150" opacity="0.4"/>
        </svg>
    </div>

    <div class="w-full max-w-md">

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-brand-600 mb-4 card-shadow">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-700 text-slate-800 tracking-tight">Carrito de Compras</h1>
            <p class="text-slate-500 text-sm mt-1">Agrega productos a tu pedido</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl card-shadow p-8">

            <div class="flex items-center gap-2 mb-6 pb-5 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-brand-50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-slate-700">Nuevo producto</h2>
            </div>

            <form action="controller.php" method="GET" class="space-y-5">

                <!-- Producto -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                        Nombre del producto
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="nombreProducto"
                            required
                            placeholder="Ej: Laptop Dell XPS 15"
                            class="input-field w-full pl-10 pr-4 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400"
                        >
                    </div>
                </div>

                <!-- Cantidad y Precio (grid) -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            Cantidad
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                </svg>
                            </div>
                            <input
                                type="number"
                                name="cantidad"
                                required
                                min="1"
                                placeholder="1"
                                class="input-field w-full pl-10 pr-3 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400"
                            >
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            Precio unitario
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-slate-400 text-sm font-medium">$</span>
                            </div>
                            <input
                                type="number"
                                step="0.01"
                                name="precioUnitario"
                                required
                                min="0"
                                placeholder="0.00"
                                class="input-field w-full pl-8 pr-3 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl placeholder-slate-400"
                            >
                        </div>
                    </div>
                </div>

                <input type="hidden" name="action" value="agregar">
                <!-- Submit -->
                <button type="submit" class="btn-primary w-full flex items-center justify-center gap-2 py-3 px-6 text-white text-sm font-semibold rounded-xl mt-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Agregar al carrito
                </button>

            </form>
        </div>

        <!-- Footer link -->
        <div class="text-center mt-5">
            <a href="listado.php" class="link-nav inline-flex items-center gap-2 text-brand-600 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Ver carrito de compras
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

    </div>
</body>
</html>