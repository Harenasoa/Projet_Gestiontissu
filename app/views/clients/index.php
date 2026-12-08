<?php
// Lien qui garde recherche et tri (on change seulement ce qui est dans $m)
$lien = function (array $m = []) use ($f) {
    $p = array_merge($f, $m);
    $p = array_filter($p, function ($v) { return $v !== '' && $v !== 0 && $v !== null; });
    return url('/clients') . ($p ? '?' . http_build_query($p) : '');
};

// En-tête cliquable : 1 clic = croissant ▲, 2e clic = décroissant ▼
$th = function ($col, $label) use ($f, $lien) {
    $actif  = $f['tri'] === $col;
    $dir    = ($actif && $f['dir'] === 'asc') ? 'desc' : 'asc';
    $fleche = $actif ? ($f['dir'] === 'asc' ? ' ▲' : ' ▼') : '';
    return '<th><a href="' . e($lien(['tri' => $col, 'dir' => $dir, 'page' => 1])) . '" class="text-dark text-decoration-none">'
         . e($label) . $fleche . '</a></th>';
};

$filtre = $f['q'] !== '';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Clients <small class="text-muted fs-6">(<?= $total ?>)</small></h2>
  <a href="<?= url('/clients/nouveau') ?>" class="btn btn-primary">+ Nouveau client</a>
</div>

<!-- <?php if ($message): ?>
  <div class="alert alert-<?= $message[0] ?>"><?= e($message[1]) ?></div>
<?php endif; ?> -->

<!-- Recherche : formulaire GET, valeurs gardées dans l'adresse -->
<form method="get" action="<?= url('/clients') ?>" class="row g-2 mb-3">
  <input type="hidden" name="tri" value="<?= e($f['tri']) ?>">
  <input type="hidden" name="dir" value="<?= e($f['dir']) ?>">
  <div class="col-md-6">
    <input type="search" name="q" id="q" class="form-control"
           placeholder="Rechercher (nom, prénom, téléphone, email)..." value="<?= e($f['q']) ?>">
  </div>
  <div class="col-md-3 d-flex gap-2">
    <button class="btn btn-outline-primary">Rechercher</button>
    <?php if ($filtre): ?><a href="<?= url('/clients') ?>" class="btn btn-outline-secondary">Réinitialiser</a><?php endif; ?>
  </div>
</form>

<script>
// Recherche automatique 400 ms après la dernière touche
(function () {
  var q = document.getElementById('q'), t;
  q.addEventListener('input', function () {
    clearTimeout(t);
    t = setTimeout(function () { q.form.submit(); }, 400);
  });
  if (q.value !== '') { q.focus(); q.setSelectionRange(q.value.length, q.value.length); }
})();
</script>

<?php if (count($clients) === 0): ?>
  <div class="alert alert-info">
    <?= $filtre ? 'Aucun client ne correspond à votre recherche.' : 'Aucun client pour le moment.' ?>
  </div>
<?php else: ?>
  <table class="table table-striped bg-white">
    <thead>
      <tr>
        <?= $th('id_client', '#') ?>
        <?= $th('nom', 'Nom') ?>
        <?= $th('prenom', 'Prénom') ?>
        <?= $th('telephone', 'Téléphone') ?>
        <?= $th('email', 'Email') ?>
        <th></th>
      </tr>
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

  <?php if ($nbPages > 1): ?>
  <nav>
    <ul class="pagination">
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e($lien(['page' => $page - 1])) ?>">Précédent</a>
      </li>
      <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= e($lien(['page' => $i])) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?= $page >= $nbPages ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e($lien(['page' => $page + 1])) ?>">Suivant</a>
      </li>
    </ul>
  </nav>
  <?php endif; ?>
<?php endif; ?>
