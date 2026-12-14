<?php $filtre = $f['q'] !== ''; ?>
<header class="ph">
  <h2 class="stitch">Clients</h2><span class="cnt">(<?= $total ?>)</span>
  <div class="ph-act"><a href="<?= url('/clients/nouveau') ?>" class="btn">Ajouter un client</a></div>
</header>

<form method="get" action="<?= url('/clients') ?>" class="panel filt" role="search">
  <input type="hidden" name="tri" value="<?= e($f['tri']) ?>">
  <input type="hidden" name="dir" value="<?= e($f['dir']) ?>">
  <label class="f" for="q">Rechercher
    <input type="search" id="q" name="q" placeholder="Nom, téléphone ou e-mail"
           value="<?= e($f['q']) ?>" data-search="etat-recherche" <?= $filtre ? 'autofocus' : '' ?>>
  </label>
  <?php if ($filtre): ?><div class="acts"><a href="<?= url('/clients') ?>" class="b2">Effacer</a></div><?php endif; ?>
  <span id="etat-recherche" class="kd" aria-live="polite"></span>
</form>

<?php if (!$clients): ?>
  <div class="panel">
    <?= $filtre
        ? etat_vide('Aucun client', 'Aucun résultat pour « ' . $f['q'] . ' ». Vérifiez l’orthographe ou effacez la recherche.', url('/clients'), 'Effacer la recherche')
        : etat_vide('Aucun client enregistré', 'Ajoutez un client pour pouvoir lui associer des commandes.', url('/clients/nouveau'), 'Ajouter un client') ?>
  </div>
<?php else: ?>
  <div class="panel tw">
    <table>
      <thead>
        <tr>
          <?= th_tri('/clients', $f, 'nom', 'Nom') ?>
          <?= th_tri('/clients', $f, 'telephone', 'Téléphone') ?>
          <th>E-mail</th>
          <?= th_tri('/clients', $f, 'nb_commandes', 'Commandes', 'r') ?>
          <?= th_tri('/clients', $f, 'derniere', 'Dernière commande') ?>
          <th><span class="visually-hidden">Actions</span></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($clients as $i => $c): ?>
        <tr style="animation-delay: <?= 0.05 + $i * 0.05 ?>s">
          <td><a href="<?= url('/clients/' . $c['id_client']) ?>"><?= e(trim($c['nom'] . ' ' . $c['prenom'])) ?></a></td>
          <td class="nw"><?= e($c['telephone']) ?></td>
          <td><?= e($c['email']) ?></td>
          <td class="r"><?= (int)$c['nb_commandes'] ?></td>
          <td><?= $c['derniere_commande'] ? format_date($c['derniere_commande'], false) : '<span class="muted">—</span>' ?></td>
          <td class="r"><a href="<?= url('/clients/' . $c['id_client'] . '/modifier') ?>" class="b2">Modifier</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?= pagination('/clients', $f, $page, $nbPages) ?>
<?php endif; ?>
