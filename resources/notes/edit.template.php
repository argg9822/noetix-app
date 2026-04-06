<div class="flex h-screen bg-slate-950 text-slate-200">

    <!-- SIDEBAR CATEGORÍAS -->
    <aside class="w-60 bg-slate-900 border-r border-slate-800 flex flex-col">

        <div class="p-4 text-sm text-slate-400 uppercase">
            Categorías
        </div>

        <nav class="flex-1 px-3 space-y-1">

            <button class="w-full text-left px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-700">
                Backend
            </button>

            <button class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-800">
                Frontend
            </button>

            <button class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-800">
                IA
            </button>

        </nav>

    </aside>


    <!-- SIDEBAR NOTAS -->
    <aside class="w-72 bg-slate-900 border-r border-slate-800 flex flex-col">

        <div class="flex justify-between items-center p-4 border-b border-slate-800">

            <span class="font-medium">
                Notas
            </span>

            <button class="text-indigo-400 hover:text-indigo-300 text-sm">
                + Nueva
            </button>

        </div>

        <div class="overflow-y-auto">

            <div class="px-4 py-3 hover:bg-slate-800 cursor-pointer border-l-2 border-indigo-500">
                <p class="font-medium text-sm">
                    Qué es Express.js
                </p>

                <p class="text-xs text-slate-400">
                    Actualizado hace 2 días
                </p>
            </div>

            <div class="px-4 py-3 hover:bg-slate-800 cursor-pointer">
                <p class="font-medium text-sm">
                    Middlewares
                </p>

                <p class="text-xs text-slate-400">
                    Actualizado hace 4 días
                </p>
            </div>

        </div>

    </aside>


    <!-- EDITOR -->
    <main class="flex-1 flex flex-col">

        <!-- HEADER -->
        <header class="flex justify-between items-center px-8 py-4 border-b border-slate-800">

            <div class="text-sm text-slate-400">
                Backend / Node.js
            </div>

            <div class="flex gap-3">

                <button class="text-slate-400 hover:text-white text-sm">
                    Guardado
                </button>

                <button class="bg-indigo-600 hover:bg-indigo-500 px-3 py-1 rounded-lg text-sm">
                    Guardar
                </button>

            </div>

        </header>


        <!-- EDITOR -->
        <div class="flex-1 overflow-y-auto flex justify-center">

            <div class="w-full max-w-3xl px-10 py-12">

                <!-- TÍTULO -->
                <input
                    type="text"
                    placeholder="Título de la nota"
                    class="w-full bg-transparent text-4xl font-semibold outline-none mb-6 placeholder-slate-600"
                >


                <!-- EDITOR TEXTO -->
                <textarea
                    placeholder="Empieza a escribir tus apuntes..."
                    class="w-full h-[600px] bg-transparent resize-none outline-none text-lg leading-relaxed placeholder-slate-600"
                ></textarea>

            </div>

        </div>

    </main>

</div>