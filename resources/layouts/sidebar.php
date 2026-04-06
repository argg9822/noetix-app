<!-- SIDEBAR -->
<aside class="w-64 bg-slate-900 border-r border-slate-800 flex flex-col">

    <div class="p-6 text-xl font-semibold">
        <a href="/">
            Noetix
        </a>    
    </div>

    <nav class="flex-1 px-4 space-y-2">

        <p class="text-xs text-slate-500 uppercase mb-2 flex justify-between items-center">
            Categorías
            <a href="/categories" class="text-slate-400 hover:text-slate-200">
                <i class="fa-solid fa-gear"></i>
            </a>
        </p>

        <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-700 bg-slate-800 ">
            Backend
        </a>

        <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-800">
            Frontend
        </a>

        <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-800">
            Analítica de Datos
        </a>

        <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-800">
            Inteligencia Artificial
        </a>

        <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-800">
            Otros
        </a>

        <p class="text-xs text-slate-500 uppercase mb-2 flex justify-between items-center">
            Cursos
            <a href="/courses" class="text-slate-400 hover:text-slate-200">
                <i class="fa-solid fa-book"></i>
            </a>
        </p>

    </nav>

    <div class="p-4 border-t border-slate-800 flex justify-between gap-2">
        
        <button class="w-full bg-indigo-600 hover:bg-indigo-500 rounded-lg font-medium">
            <a href="/notes/create" class="flex items-center justify-center gap-2 py-2" title="Nueva nota">
                <i class="fa-solid fa-plus fa-xs"></i>
                <i class="fa-solid fa-note-sticky"></i>
            </a>
        </button>
    
        <button class="w-full bg-red-600 hover:bg-red-500 rounded-lg font-medium">
            <a href="/courses/create" class="flex items-center justify-center gap-2 py-2" title="Nuevo curso">
                <i class="fa-solid fa-plus fa-xs"></i>
                <i class="fa-solid fa-book"></i>
            </a>
        </button>
        
    </div>

</aside>

<main class="flex-1 flex flex-col">

    <header class="flex justify-between items-center px-8 py-4 border-b border-slate-800">

        <h1 class="text-2xl font-semibold">
            <?= $title ?? 'Anotaciones'; ?>
        </h1>

        <div class="flex items-center gap-4">
            <input
                type="text"
                placeholder="Buscar..."
                class="bg-slate-900 border border-slate-700 rounded-lg px-4 py-1 w-72 focus:outline-none focus:border-indigo-500"
            >
            
            <!-- photo avatar -->
            <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-sm font-medium text-slate-200">
                JD
            </div>
        </div>
    </header>
