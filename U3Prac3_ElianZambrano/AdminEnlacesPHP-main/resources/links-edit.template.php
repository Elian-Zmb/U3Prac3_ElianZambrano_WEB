<?php require __DIR__ . '/partials/header.php'; ?>

<section class="max-w-2xl mx-auto py-16 px-6">
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-extrabold text-slate-800">Editar Recurso</h1>
        <p class="text-slate-500 mt-2">Modifica la información del enlace seleccionado en la base de datos.</p>
    </div>

    <form method="POST" action="<?= $_SERVER['SCRIPT_NAME'] ?>/links/update" class="space-y-6 bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        
        <input type="hidden" name="id" value="<?= htmlspecialchars($link['id']) ?>">

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Título del Recurso</label>
            <input type="text" name="title" required 
                   value="<?= htmlspecialchars($link['title'] ?? $link['descripcion'] ?? '') ?>"
                   class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-slate-50">
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">URL de Acceso</label>
            <input type="url" name="url" required 
                   value="<?= htmlspecialchars($link['url']) ?>"
                   class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-slate-50">
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Descripción Técnica</label>
            <textarea name="description" required rows="4"
                      class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-slate-50"><?= htmlspecialchars($link['description'] ?? '') ?></textarea>
        </div>

        <div class="pt-4 flex items-center gap-4">
            <button type="submit"
                class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Actualizar Registro
            </button>
            
            <a href="<?= $_SERVER['SCRIPT_NAME'] ?>/links" class="px-6 py-3 text-slate-600 font-semibold hover:text-slate-800 transition">
                Cancelar
            </a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>