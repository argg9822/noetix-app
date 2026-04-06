<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="p-8 space-y-8 overflow-y-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-semibold">
                Administrar
            </h2>
            <p class="text-sm text-slate-400">
                Categorías de tus cursos
            </p>
        </div>

        <button onclick="openCategoryModal()" class="bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded-lg font-medium cursor-pointer">
            <i class="fa-solid fa-plus"></i> Nueva categoría
        </button>

    </div>


    <!-- TABLA -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">

        <table class="w-full">
            <thead class="bg-slate-800 text-sm text-slate-400">
                <tr>
                    <th class="text-left px-6 py-3">Nombre</th>
                    <th class="text-left px-6 py-3">Descripción</th>
                    <th class="text-left px-6 py-3">Fecha creación</th>
                    <th class="text-right px-6 py-3">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-800">
                <?php foreach ($categories as $category) : ?>
                    <!-- FILA -->
                    <tr class="hover:bg-slate-800">

                        <td class="px-6 py-4 font-medium">
                            <?= $category['name']; ?>
                        </td>

                        <td class="px-6 py-4 text-slate-400">
                            <?= $category['description']; ?>
                        </td>

                        <td class="px-6 py-4 text-slate-400">
                            <?= date('d M Y', strtotime($category['created_at'])); ?>
                        </td>

                        <td class="px-6 py-4 flex justify-end gap-3">

                            <a href="/edit-category?id=<?= $category['id']; ?>" class="text-indigo-400 hover:text-indigo-300 text-sm" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <form action="/categories/delete" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta categoría?')">
                                <input type="hidden" name="id" value="<?= $category['id']; ?>">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-red-400 hover:text-red-300 text-sm" title="Eliminar">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
<?php require __DIR__ . '/create.template.php'; ?>

<script>
    <?php if(!empty($errors)): ?>
        openCategoryModal();
    <?php endif; ?>

    function openCategoryModal() {
        document.getElementById("categoryModal").classList.remove("hidden")
    }

    function closeCategoryModal() {
        document.getElementById("categoryModal").classList.add("hidden")
    }

    const modal = document.getElementById("categoryModal")

    modal.addEventListener("click", function(e){

        if(e.target === modal){
            closeCategoryModal()
        }

    })
</script>