<nav class="bg-slate-900 border-b border-blue-500/30 shadow-xl">
    <div class="mx-auto max-w-7xl flex h-16 items-center justify-between px-6">
        <div class="flex-shrink-0 flex items-center">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3 shadow-lg shadow-blue-500/20">
                <span class="text-white font-bold text-lg">E</span>
            </div>
            <span class="text-white font-semibold tracking-wider text-sm uppercase hidden sm:block">
                Dev<span class="text-blue-400">Archive</span>
            </span>
        </div>

        <div class="flex gap-2">
            <?php 
            // 1. Detección automática de la base para XAMPP
            // Esto asegura que el enlace siempre apunte al Front Controller (index.php)
            $scriptName = $_SERVER['SCRIPT_NAME']; 
            $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            
            // Extraemos la ruta virtual eliminando el path físico del script
            $currentVirtualPath = str_replace($scriptName, '', $requestUri);
            if ($currentVirtualPath === '' || $currentVirtualPath === false) { 
                $currentVirtualPath = '/'; 
            }
            
            // 2. Mapa de navegación (Mantenemos tu estructura de la Tarea 3)
            $navLinks = [
                '/' => 'Inicio',
                '/about' => 'Acerca de',
                '/links' => 'Proyectos',
                '/post' => 'Post'
            ];

            foreach ($navLinks as $path => $label): 
                // Comparamos la ruta virtual con el mapa para activar el estilo
                $isActive = ($currentVirtualPath === $path);
            ?>
                <a href="<?= $scriptName . ($path === '/' ? '' : $path) ?>"
                   class="<?= $isActive 
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50 border-blue-400/30' 
                        : 'text-slate-300 hover:bg-slate-800 hover:text-blue-400 border-transparent' 
                   ?> transition-all duration-200 ease-in-out rounded-md px-4 py-2 text-sm font-medium border">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</nav>