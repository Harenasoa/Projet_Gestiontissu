<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Clients <small class="text-muted fs-6">(<?= $total ?>)</small></h2>
  <a href="<?= url('/clients/nouveau') ?>" class="btn btn-primary">+ Nouveau client</a>
</div>

<?php if ($message): ?>
  <div class="alert alert-<?= $message[0] ?>"><?= e($message[1]) ?></div>
<?php endif; ?>

<?php if (count($clients) === 0): ?>
  <div class="alert alert-info">Aucun client pour le moment.</div>
<?php else: ?>
  <table class="table table-striped bg-white">
    <thead>
      <tr><th>#</th><th>Nom</th><th>Prénom</th><th>Téléphone</th><th>Email</th><th></th></tr>
    </thead>
    <tbody>
      <?php foreach ($clients as $c): ?>
      <tr>
        <td><?= $c['id_client'] ?></td>
        <td><?= e($c['nom']) ?></td>
        <td><?= e($c['prenom']) ?></td>
        <td><?= e($c['telephone']) ?></td>
        <td><?= e($c['email']) ?></td>
        <td class="text-end">
          <a href="<?= url('/clients/' . $c['id_client']) ?>" class="btn btn-sm btn-outline-secondary">Détail</a>
          <a href="<?= url('/clients/' . $c['id_client'] . '/modifier') ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Pagination -->
  <?php if ($nbPages > 1): ?>
  <nav>
    <ul class="pagination">
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= url('/clients?page=' . ($page - 1)) ?>">Précédent</a>
      </li>
      <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= url('/clients?page=' . $i) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?= $page >= $nbPages ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= url('/clients?page=' . ($page + 1)) ?>">Suivant</a>
      </li>
    </ul>
  </nav>
  <?php endif; ?>
<?php endif; ?>
