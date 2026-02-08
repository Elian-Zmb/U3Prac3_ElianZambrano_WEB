<?php require __DIR__ . '/partials/header.php'; ?>

<section class="max-w-6xl mx-auto py-20 px-6 text-center">
    <div class="mb-16">
        <h1 class="text-6xl font-extrabold text-slate-900 mb-6 tracking-tight">
            Admin<span class="text-blue-600">Enlaces</span> PHP
        </h1>

        <p class="text-xl text-slate-600 mb-10 max-w-3xl mx-auto leading-relaxed">
            Plataforma de gestión de recursos tecnológicos desarrollada bajo el patrón 
            <strong class="text-slate-800">MVC (Modelo-Vista-Controlador)</strong>, integrando persistencia 
            en base de datos y operaciones completas de CRUD.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="/links" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-4 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                Gestionar Proyectos
            </a>

            <a href="/post" class="bg-white hover:bg-slate-50 text-slate-700 font-bold px-8 py-4 rounded-xl border border-slate-200 shadow-sm transition-all flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Leer Documentación
            </a>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-8 text-left border-t border-slate-100 pt-16">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow">
            <div class="text-blue-600 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-3">Ciclo CRUD Completo</h3>
            <p class="text-slate-600 leading-relaxed text-sm">
                Implementación de Crear, Leer, Actualizar y Eliminar registros directamente 
                en la base de datos, garantizando la persistencia de la información técnica.
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow">
            <div class="text-blue-600 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-3">Seguridad y Validación</h3>
            <p class="text-slate-600 leading-relaxed text-sm">
                Uso de sentencias preparadas (PDO) para mitigar inyecciones SQL y validación 
                de datos en el servidor antes de cada operación de escritura.
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow">
            <div class="text-blue-600 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-3">Arquitectura Escalable</h3>
            <p class="text-slate-600 leading-relaxed text-sm">
                Estructura de archivos organizada por capas, separando el ruteo, los controladores 
                y las vistas para facilitar el mantenimiento del software.
            </p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>