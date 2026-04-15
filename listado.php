<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras — Listado</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <script src="css/config.js"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 p-4 md:p-8">

    <!-- Background circles -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <svg class="absolute top-0 right-0 w-96 h-96 text-blue-100 opacity-40" viewBox="0 0 400 400" fill="currentColor">
            <circle cx="350" cy="50" r="180" opacity="0.3"/>
        </svg>
        <svg class="absolute bottom-0 left-0 w-72 h-72 text-blue-200 opacity-30" viewBox="0 0 300 300" fill="currentColor">
            <circle cx="50" cy="250" r="150" opacity="0.4"/>
        </svg>
    </div>

    <div class="max-w-4xl mx-auto">

        <!-- Top nav / breadcrumb -->
        <div class="flex items-center justify-between mb-6">
            <a href="index.php" class="link-nav inline-flex items-center gap-1.5 text-slate-500 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Volver al inicio
            </a>
            <span class="text-xs text-slate-400 font-medium uppercase tracking-widest">Resumen de pedido</span>
        </div>

        <!-- Page header -->
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-brand-600 flex items-center justify-center card-shadow flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-800 tracking-tight">Carrito de compras</h1>
                <p class="text-slate-500 text-sm">Productos seleccionados para tu pedido</p>
            </div>
        </div>

        <!-- Main card -->
        <div class="bg-white rounded-2xl card-shadow overflow-hidden">

            <?php
                include_once "./ModelCarrito.php";
                $modelCarrito = new ModelCarrito();
                $carrito = $modelCarrito->obtenerProductos();
                $total = 0;
                foreach ($carrito as $p) {
                    $total += $p->getSubtotal();
                }
            ?>

            <?php if (empty($carrito)): ?>
            <!-- Empty state -->
            <div class="flex flex-col items-center justify-center py-20 px-8 text-center">
                <div class="w-20 h-20 rounded-2xl bg-slate-100 flex items-center justify-center mb-5">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-slate-600 mb-1">Tu carrito está vacío</h3>
                <p class="text-sm text-slate-400 mb-6">Agrega productos desde la pantalla de inicio</p>
                <a href="index.php" class="btn-secondary inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-brand-600 border border-brand-300 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Agregar primer producto
                </a>
            </div>

            <?php else: ?>
            <!-- Table header -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider w-8">#</th>
                            <th class="text-left px-4 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Producto</th>
                            <th class="text-center px-4 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Cantidad</th>
                            <th class="text-right px-4 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Precio unit.</th>
                            <th class="text-right px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Subtotal</th>
                    <th class="text-center px-4 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php
                            $i = 1;
                            foreach ($carrito as $index => $p):
                        ?>
                        <tr class="table-row transition-colors">
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-100 text-xs font-medium text-slate-500">
                                    <?= $i++ ?>
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-brand-50 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-slate-700"><?= htmlspecialchars($p->getNombreProducto()) ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-slate-100 text-slate-600 font-medium text-xs">
                                    <?= $p->getCantidad() ?> uds
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right text-slate-600 font-medium">
                                $<?= number_format($p->getPrecioUnitario(), 2) ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-semibold text-slate-800">$<?= number_format($p->getSubtotal(), 2) ?></span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <form action="controller.php" method="GET">
                                    <input type="hidden" name="action" value="eliminar">
                                    <input type="hidden" name="indice" value="<?= $index ?>">
                                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-white bg-rose-500 hover:bg-rose-600 rounded-lg transition">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Footer / totals -->
            <div class="border-t border-slate-100 px-6 py-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <!-- Stats -->
                    <div class="flex items-center gap-6 text-sm text-slate-500">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <?= count($carrito) ?> producto<?= count($carrito) !== 1 ? 's' : '' ?>
                        </span>
                    </div>

                    <!-- Total -->
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold">Total</p>
                            <p class="text-2xl font-bold text-slate-800">$<?= number_format($total, 2) ?></p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-brand-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>

                </div>
            </div>

            <!-- CTA row -->
            <div class="border-t border-slate-100 px-6 py-4 bg-slate-50 flex flex-col sm:flex-row gap-3 sm:justify-between">
                <a href="index.php"
                   class="btn-secondary inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-medium text-brand-600 border border-brand-300 rounded-xl bg-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Agregar más productos
                </a>
                <button
                    onclick="alert('¡Pedido procesado correctamente!')"
                    class="inline-flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 active:scale-95 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7"/>
                    </svg>
                    Confirmar pedido
                </button>
            </div>

            <?php endif; ?>

        </div>

        <!-- Footnote -->
        <p class="text-center text-xs text-slate-400 mt-6">
            Los precios no incluyen impuestos ni cargos adicionales.
        </p>

    </div>
</body>
</html>