<?php require __DIR__ . '/partials/header.php'; ?>

<div class="max-w-7xl mx-auto px-6 py-16">
    
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-extrabold text-slate-800">Registrar Nuevo Recurso</h1>
        <p class="text-slate-500 mt-2">Añade una herramienta o documentación técnica a la base de datos.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="max-w-2xl mx-auto mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 shadow-sm">
            <ul class="list-disc ml-5 font-medium">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= $_SERVER['SCRIPT_NAME'] ?>/links/create" 
          class="max-w-2xl mx-auto space-y-6 bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Título del Recurso</label>
            <input type="text" name="title" required 
                   placeholder="Ej. Documentación Oficial PHP"
                   value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                   class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-slate-50 transition-all">
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">URL de Acceso</label>
            <input type="url" name="url" required 
                   placeholder="https://example.com"
                   value="<?= htmlspecialchars($_POST['url'] ?? '') ?>"
                   class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-slate-50 transition-all">
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Descripción Técnica</label>
            <textarea name="description" required rows="4"
                      placeholder="Describe brevemente la utilidad de este enlace..."
                      class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 bg-slate-50 transition-all"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="pt-4 flex flex-col sm:flex-row items-center gap-4">
            <button type="submit"
                class="w-full sm:flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                </svg>
                Guardar Recurso
            </button>
            
            <a href="<?= $_SERVER['SCRIPT_NAME'] ?>/links" 
               class="w-full sm:w-auto text-center px-8 py-3 text-slate-600 font-semibold hover:text-slate-800 transition-colors">
               Cancelar
            </a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>