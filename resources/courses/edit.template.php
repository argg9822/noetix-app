<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="p-8 flex justify-center">

    <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- FORMULARIO -->
        <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-xl p-8">

            <div class="mb-6">

                <h2 class="text-2xl font-semibold">
                    Editar curso "<?= $course['title'] ?>"
                </h2>

                <p class="text-sm text-slate-400">
                    Modifica los detalles del curso para mantener tus apuntes organizados
                </p>

            </div>

            <form class="space-y-6" method="POST" action="/courses/update?id=<?= $course['id'] ?>">

                <!-- TITULO -->
                <div>

                    <label class="block text-sm text-slate-400 mb-2">
                        Título del curso
                    </label>

                    <input
                        type="text"
                        name="title"
                        placeholder="Ej: Introducción a Node.js"
                        value = "<?= $_POST['title'] ?? $course['title'] ?? '' ?>"
                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500"
                    >

                </div>

                <!-- CATEGORIA -->
                <div>
                    <label class="block text-sm text-slate-400 mb-2">
                        Categoría
                    </label>

                    <select name="category" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                        <option>Selecciona una categoría</option>
                        <?php foreach($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" 
                                <?= (isset($course['category_id']) && $course['category_id'] == $category['id']) ? 'selected' : '' ?>
                            >
                                <?= $category['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- DESCRIPCION -->
                <div>

                    <label class="block text-sm text-slate-400 mb-2">
                        Descripción
                    </label>

                    <textarea
                        rows="4"
                        name="description"
                        placeholder="Describe brevemente de qué trata el curso..."
                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500 resize-none"
                    ><?= $_POST['description'] ?? $course['description'] ?? '' ?></textarea>

                </div>

                <!-- BOTONES -->
                <div class="flex justify-end gap-3 pt-4">

                    <a href="/courses" class="px-4 py-2 border border-slate-700 rounded-lg hover:bg-slate-800">
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="bg-indigo-600 hover:bg-indigo-500 px-5 py-2 rounded-lg font-medium"
                    >
                        Actualizar
                    </button>

                </div>

                <?php if(!empty($errors)): ?>
                    <div class="bg-red-700 text-white p-3 rounded-lg mt-4">
                        <ul class=" text-sm">
                            <?php foreach($errors as $error): ?>
                                <li><?= $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

            </form>

        </div>

        <!-- ULTIMOS CURSOS -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">

            <h3 class="text-lg font-semibold mb-4">
                Últimos cursos
            </h3>

            <div class="space-y-3">

                <div class="p-3 rounded-lg hover:bg-slate-800 cursor-pointer">

                    <p class="font-medium text-sm">
                        Introducción a Node.js
                    </p>

                    <p class="text-xs text-slate-400">
                        Backend
                    </p>

                </div>

                <div class="p-3 rounded-lg hover:bg-slate-800 cursor-pointer">

                    <p class="font-medium text-sm">
                        React desde cero
                    </p>

                    <p class="text-xs text-slate-400">
                        Frontend
                    </p>

                </div>

                <div class="p-3 rounded-lg hover:bg-slate-800 cursor-pointer">

                    <p class="font-medium text-sm">
                        Machine Learning básico
                    </p>

                    <p class="text-xs text-slate-400">
                        IA
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>