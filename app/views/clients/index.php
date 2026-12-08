<?php $filtre = $f['q'] !== ''; ?>
<div class="top">
  <h2>Clients <span class="count">(<?= $total ?>)</span></h2>
  <a href="<?= url('/clients/nouveau') ?>" class="btn btn-primary">+ Ajouter un client</a>
</div>

<form method="get" action="<?= url('/clients') ?>" class="filters" role="search">
  <input type="hidden" name="tri" value="<?= e($f['tri']) ?>">
  <input type="hidden" name="dir" value="<?= e($f['dir']) ?>">
  <div class="grow">
    <label class="form-label" for="q">Rechercher</label>
    <input type="search" id="q" name="q" class="form-control" placeholder="Nom, téléphone ou e-mail…"
           value="<?= e($f['q']) ?>" data-search="etat-recherche" <?= $filtre ? 'autofocus' : '' ?>>
  </div>
  <button class="btn btn-outline-secondary">Rechercher</button>
  <?php if ($filtre): ?><a href="<?= url('/clients') ?>" class="btn btn-outline-secondary">Réinitialiser</a><?php endif; ?>
  <span id="etat-recherche" class="searching" aria-live="polite"></span>
</form>

<div class="panel">
<?php if (!$clients): ?>
  <?= $filtre
      ? etat_vide('Aucun client ne correspond', 'Aucun résultat pour « ' . $f['q'] . ' ». Vérifiez l\'orthographe ou effacez la recherche.', url('/clients'), 'Effacer la recherche')
      : etat_vide('Aucun client enregistré', 'Ajoutez un client pour pouvoir lui associer des commandes.', url('/clients/nouveau')) ?>
<?php else: ?>
  <table>
    <thead>
      <tr>
        <?= th_tri('/clients', $f, 'nom', 'Nom') ?>
        <?= th_tri('/clients', $f, 'telephone', 'Téléphone') ?>
        <th>E-mail</th>
        <?= th_tri('/clients', $f, 'nb_commandes', 'Commandes', 'num') ?>
        <?= th_tri('/clients', $f, 'derniere', 'Dernière commande') ?>
        <th><span class="visually-hidden">Actions</span></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($clients as $c): ?>
      <tr>
        <td><a href="<?= url('/clients/' . $c['id_client']) ?>"><?= e(trim($c['nom'] . ' ' . $c['prenom'])) ?></a></td>
        <td><?= e($c['telephone']) ?></td>
        <td><?= e($c['email']) ?></td>
        <td class="num"><?= (int)$c['nb_commandes'] ?></td>
        <td><?= $c['derniere_commande'] ? format_date($c['derniere_commande'], false) : '<span class="muted">—</span>' ?></td>
        <td class="actions">
          <a href="<?= url('/clients/' . $c['id_client']) ?>" class="btn btn-sm btn-outline-secondary">Détail</a>
          <a href="<?= url('/clients/' . $c['id_client'] . '/modifier') ?>" class="btn btn-sm btn-outline-secondary">Modifier</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
</div>
<?= pagination('/clients', $f, $page, $nbPages) ?>
