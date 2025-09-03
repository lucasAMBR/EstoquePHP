<div class="mb-4">
  <a href="/?route=products.create" class="px-4 py-2 bg-blue-600 text-white rounded">Novo Produto</a>
</div>

<table class="w-full bg-white rounded shadow">
  <thead>
    <tr class="text-left">
      <th class="p-3">ID</th>
      <th class="p-3">Nome</th>
      <th class="p-3">Preço</th>
      <th class="p-3">Ações</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($products as $p): ?>
    <tr class="border-t">
      <td class="p-3"><?= htmlspecialchars($p['id']) ?></td>
      <td class="p-3"><?= htmlspecialchars($p['name']) ?></td>
      <td class="p-3">R$ <?= number_format($p['price'], 2, ',', '.') ?></td>
      <td class="p-3">
        <a class="mr-2 bg-blue-600 text-white p-2 rounded-md" href="/?route=products.edit&id=<?= $p['id'] ?>">Editar</a>

        <form style="display:inline" method="post" action="/?route=products.delete" onsubmit="return confirm('Confirmar exclusão?')">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <input type="hidden" name="csrf" value="<?= \App\helpers\Csrf::generate() ?>">
          <button class="mr-2 bg-red-600 text-white p-2 rounded-md">Excluir</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
