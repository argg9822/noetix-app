<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="p-8 space-y-8 overflow-y-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-semibold">
                <?= $category['name']; ?>
            </h2>
            <p class="text-sm text-slate-400">
                <?= $category['description']; ?>
            </p>
        </div>

    </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>