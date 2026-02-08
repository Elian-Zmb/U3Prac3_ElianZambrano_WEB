<?php require __DIR__ . '/partials/header.php'; ?>

<div class="max-w-7xl mx-auto px-6 py-12">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-slate-200 pb-8 mb-12 gap-4">
        <div>
            <h2 class="text-4xl font-extrabold text-slate-800 tracking-tight">
                Gestión de Enlaces <span class="text-blue-600">(CRUD)</span>
            </h2>
            <p class="text-lg text-slate-500 mt-2">
                Panel de administración para recursos tecnológicos y documentación.
            </p>
        </div>

        <div class="flex-shrink-0">
            <a href="<?= $_SERVER['SCRIPT_NAME'] ?>/links/create"
               class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-sm font-bold rounded-xl text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Registrar Nuevo Enlace
            </a>
        </div>
    </div>

    <div class="space-y-16">
        <?php foreach ($enlacesCategorizados as $categoria => $enlaces): ?>
            <section>
                <h2 class="text-2xl font-bold text-slate-700 mb-6 flex items-center">
                    <span class="w-2 h-8 bg-blue-600 rounded-full mr-3"></span>
                    <?= htmlspecialchars($categoria) ?>
                </h2>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($enlaces as $enlace): ?>
                        <div class="bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 p-6 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 mb-2">
                                    <?= htmlspecialchars($enlace['title'] ?? $enlace['descripcion']); ?>
                                </h3>
                                <p class="text-xs text-blue-500 font-mono break-all mb-4">
                                    <?= htmlspecialchars($enlace['url']); ?>
                                </p>
                                <p class="text-sm text-slate-600 line-clamp-3 mb-4">
                                    <?= htmlspecialchars($enlace['description'] ?? ''); ?>
                                </p>
                            </div>

                            <div class="mt-4 pt-4 border-t border-slate-50 flex items-center justify-between">
                                <a href="<?= $enlace['url']; ?>" target="_blank"
                                   class="text-sm font-medium text-slate-500 hover:text-blue-600 transition flex items-center">
                                    Visitar 
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                </a>

                                <div class="flex gap-2">
                                    <a href="<?= $_SERVER['SCRIPT_NAME'] ?>/links/edit?id=<?= $enlace['id']; ?>"
                                       class="text-xs font-bold text-blue-600 hover:bg-blue-50 px-3 py-1.5 rounded-lg transition border border-blue-100 flex items-center">
                                        EDITAR
                                    </a>

                                    <form method="POST" action="<?= $_SERVER['SCRIPT_NAME'] ?>/links/delete" 
                                          onsubmit="return confirm('¿Estás seguro de que deseas eliminar este registro de forma permanente?');" 
                                          class="inline">
                                       
                                       <input type="hidden" name="id" value="<?= $enlace['id']; ?>">
                                       
                                       <button type="submit" 
                                                class="text-xs font-bold text-red-600 hover:bg-red-50 px-3 py-1.5 rounded-lg transition border border-red-100 uppercase cursor-pointer">
                                          Eliminar
                                       </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>