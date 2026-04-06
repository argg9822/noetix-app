<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="p-8 space-y-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-semibold">
                Administrar
            </h2>

            <p class="text-sm text-slate-400">
                Gestiona los cursos donde guardas tus apuntes
            </p>
        </div>

        <a href="/courses/create" class="bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded-lg font-medium">
            + Nuevo curso
        </a>

    </div>


    <!-- BUSCADOR -->
    <div class="max-w-md">

        <input
            type="text"
            placeholder="Buscar curso..."
            class="w-full bg-slate-900 border border-slate-800 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500"
        >

    </div>


    <!-- GRID DE CURSOS -->
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">

        <!-- CARD CURSO -->
         <?php foreach($courses as $course): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 hover:border-indigo-500 transition">

                <div class="flex justify-between items-start mb-4">

                    <div>

                        <h3 class="text-lg font-semibold">
                            <?= $course['title'] ?>
                        </h3>

                        <p class="text-sm text-slate-400">
                            <?= $course['category_name'] ?>
                        </p>

                    </div>

                    <span class="text-xs bg-slate-800 px-2 py-1 rounded">
                        12 notas
                    </span>

                </div>

                <p class="text-sm text-slate-400 mb-6">

                    <?= $course['description'] ?>

                </p>

                <div class="flex justify-between items-center">

                    <button class="text-indigo-400 hover:text-indigo-300 text-sm">
                        Ver notas
                    </button>

                    <div class="flex gap-4">

                        <a href="/courses/edit?id=<?= $course['id'] ?>" class="text-slate-400 hover:text-white text-sm">
                            Editar
                        </a>

                        <form action="/courses/delete" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este curso?')">
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" value="<?= $course['id'] ?>" name="id">
                            <button type="submit" class="text-red-400 hover:text-red-300 text-sm">
                                Eliminar
                            </button>
                        </form>

                    </div>

                </div>

            </div>
        <?php endforeach; ?>
        
        <!-- <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 hover:border-indigo-500 transition">

            <div class="flex justify-between items-start mb-4">

                <div>

                    <h3 class="text-lg font-semibold">
                        Introducción a Node.js
                    </h3>

                    <p class="text-sm text-slate-400">
                        Backend
                    </p>

                </div>

                <span class="text-xs bg-slate-800 px-2 py-1 rounded">
                    12 notas
                </span>

            </div>

            <p class="text-sm text-slate-400 mb-6">

                Aprende los fundamentos de Node.js, Express y creación
                de APIs backend.

            </p>

            <div class="flex justify-between items-center">

                <button class="text-indigo-400 hover:text-indigo-300 text-sm">
                    Ver notas
                </button>

                <div class="flex gap-4">

                    <button class="text-slate-400 hover:text-white text-sm">
                        Editar
                    </button>

                    <button class="text-red-400 hover:text-red-300 text-sm">
                        Eliminar
                    </button>

                </div>

            </div>

        </div> -->


        <!-- CARD CURSO -->
        <!-- <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 hover:border-indigo-500 transition">

            <div class="flex justify-between items-start mb-4">

                <div>

                    <h3 class="text-lg font-semibold">
                        React desde cero
                    </h3>

                    <p class="text-sm text-slate-400">
                        Frontend
                    </p>

                </div>

                <span class="text-xs bg-slate-800 px-2 py-1 rounded">
                    8 notas
                </span>

            </div>

            <p class="text-sm text-slate-400 mb-6">

                Componentes, hooks, estado y arquitectura moderna
                para aplicaciones React.

            </p>

            <div class="flex justify-between items-center">

                <button class="text-indigo-400 hover:text-indigo-300 text-sm">
                    Ver notas
                </button>

                <div class="flex gap-4">

                    <button class="text-slate-400 hover:text-white text-sm">
                        Editar
                    </button>

                    <button class="text-red-400 hover:text-red-300 text-sm">
                        Eliminar
                    </button>

                </div>

            </div>

        </div> -->

    </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>