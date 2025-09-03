<?php $old = $old ?? []; ?>
<?php if (!empty($errors)): ?>
  <div class="mb-4 p-3 bg-red-100 border border-red-200 rounded">
    <ul>
      <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" action="/?route=products.store" class="bg-white p-4 rounded shadow">
  <input type="hidden" name="csrf" value="<?= \App\helpers\Csrf::generate() ?>">
  <div class="mb-3">
    <label class="block mb-1">Nome</label>
    <input name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" class="w-full border p-2 rounded">
  </div>
  <div class="mb-3">
    <label class="block mb-1">Descrição</label>
    <textarea name="description" class="w-full border p-2 rounded"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
  </div>
  <div class="mb-3">
    <label class="block mb-1">Preço</label>
    <input name="price" value="<?= htmlspecialchars($old['price'] ?? '0.00') ?>" class="w-32 border p-2 rounded">
  </div>
  <div>
    <button class="px-4 py-2 bg-green-600 text-white rounded">Salvar</button>
    <a href="/?route=products.index" class="ml-2">Cancelar</a>
  </div>
</form>
