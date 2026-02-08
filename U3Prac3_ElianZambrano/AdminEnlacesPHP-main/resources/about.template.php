<?php require __DIR__ . '/partials/header.php'; ?>

<section class="max-w-4xl mx-auto py-16 px-6">
    <div class="border-b border-slate-200 pb-8 mb-10">
        <h1 class="text-4xl font-extrabold text-slate-800 tracking-tight">
            Acerca de <span class="text-blue-600">AdminEnlacesPHP</span>
        </h1>
        <p class="text-lg text-slate-500 mt-2">Arquitectura MVC y Gestión de Datos Dinámicos.</p>
    </div>

    <div class="prose prose-slate max-w-none">
        <p class="text-slate-700 mb-6 leading-relaxed text-lg">
            Este proyecto ha sido desarrollado para la asignatura de 
            <strong class="text-slate-900">Aplicación de Tecnologías Web</strong>. Representa la evolución de una aplicación estática hacia un sistema de gestión completo mediante la implementación de un **CRUD (Create, Read, Update, Delete)**.
        </p>

        <p class="text-slate-700 mb-10 leading-relaxed">
            La arquitectura se basa en el patrón **Modelo-Vista-Controlador (MVC)**, donde se separa estrictamente la lógica de negocio (procesamiento de peticiones SQL) de la capa de presentación. Esto permite un código escalable, seguro y fácil de mantener.
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 mt-10">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:border-blue-300 transition-colors">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-5">
                <span class="text-2xl">🎯</span>
            </div>
            <h2 class="text-xl font-bold text-slate-800 mb-3">Objetivo de la Tarea 3</h2>
            <p class="text-slate-600 text-sm leading-relaxed">
                Implementar la persistencia de datos mediante una base de datos relacional y desarrollar las funcionalidades de actualización y eliminación de registros de forma segura.
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:border-blue-300 transition-colors">
            <div class="w-12 h-12 bg-slate-100 rounded-lg flex items-center justify-center mb-5">
                <span class="text-2xl">🛠</span>
            </div>
            <h2 class="text-xl font-bold text-slate-800 mb-3">Stack Tecnológico</h2>
            <p class="text-slate-600 text-sm leading-relaxed">
                PHP 8.x, PostgreSQL/MySQL para la persistencia, Tailwind CSS para el diseño de interfaz y un motor de ruteo personalizado.
            </p>
        </div>
    </div>
    
    <div class="mt-16 pt-8 border-t border-slate-100 text-center">
        <p class="text-slate-400 text-sm italic">
            Desarrollado por: <span class="font-semibold text-slate-600">Elian Zambrano</span>
        </p>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>