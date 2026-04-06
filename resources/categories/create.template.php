<!-- MODAL NUEVA CATEGORÍA -->
<div id="categoryModal" class="fixed inset-0 bg-black/60 flex items-center justify-center hidden">

    <div class="bg-slate-900 border border-slate-800 rounded-xl w-full max-w-md p-6">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6">

            <h3 class="text-lg font-semibold">
                Nueva categoría
            </h3>

            <button onclick="closeCategoryModal()" 
                class="text-slate-400 hover:text-white text-xl cursor-pointer">
                <i class="fas fa-xmark"></i>
            </button>

        </div>

        <form action="/categories/store" class="space-y-4" method="POST">
            <div>

                <label class="text-sm text-slate-400 block mb-1">
                    Nombre de la categoría
                </label>

                <input
                    type="text"
                    name="name"
                    placeholder="Ej: Backend"
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500"
                    value="<?=  $_POST['name'] ?? '' ?>"
                >

            </div>

            <div>
                <label class="text-sm text-slate-400 block mb-1">
                    Descripción
                </label>

                <input
                    type="text"
                    name="description"
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500"
                    value="<?=  $_POST['description'] ?? '' ?>"
                >
            </div>

            <!-- BOTONES -->
            <div class="flex justify-end gap-3 pt-4">

                <button
                    type="button"
                    onclick="closeCategoryModal()"
                    class="px-4 py-2 rounded-lg border border-slate-700 hover:bg-slate-800">
                    Cancelar
                </button>

                <button
                    type="submit"
                    class="bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded-lg font-medium">
                    Crear categoría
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

</div>