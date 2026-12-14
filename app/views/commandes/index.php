<?php
$filtre = $f['q'] !== '' || $f['statut'] !== '' || $f['du'] !== '' || $f['au'] !== '' || $f['client'] || $f['retard'];
$nomClient = function ($k) {
    $nom = e(trim($k['client_nom'] . ' ' . $k['client_prenom']));
    return $k['client_supprime'] ? '<span class="supprime">' . $nom . ' (supprimé)</span>' : $nom;
};
?>
<div class="top">
  <h2>Commandes <span class="count">(<?= (int)$totaux['nb'] ?>)</span></h2>
  <a href="<?= url('/commandes/nouvelle') ?>" class="btn btn-primary">+ Nouvelle commande</a>
</div>

<?php if (!est_gestionnaire()): ?>
  <p class="muted small mb-2">Vous voyez uniquement les commandes que vous avez créées.</p>
<?php endif; ?>

<form method="get" action="<?= url('/commandes') ?>" class="filters" role="search">
  <input type="hidden" name="tri" value="<?= e($f['tri']) ?>">
  <input type="hidden" name="dir" value="<?= e($f['dir']) ?>">
  <?php if ($f['client']): ?><input type="hidden" name="client" value="<?= (int)$f['client'] ?>"><?php endif; ?>
  <?php if ($f['retard']): ?><input type="hidden" name="retard" value="1"><?php endif; ?>
  <div class="grow">
    <label class="form-label" for="q">Rechercher</label>
    <input type="search" id="q" name="q" class="form-control" placeholder="N° de commande ou client…" value="<?= e($f['q']) ?>"
           data-search="etat-recherche" <?= $f['q'] !== '' ? 'autofocus' : '' ?>>
  </div>
  <div>
    <label class="form-label" for="statut">Statut</label>
    <select id="statut" name="statut" class="form-select" data-auto-submit>
      <option value="">Tous</option>
      <?php foreach (CommandeRepository::FILTRES_STATUT as $cle => $s): ?>
        <option value="<?= $cle ?>" <?= $f['statut'] === $cle ? 'selected' : '' ?>><?= e($s[0]) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="form-label" for="du">Du</label>
    <input type="date" id="du" name="du" class="form-control" value="<?= e($f['du']) ?>" data-auto-submit>
  </div>
  <div>
    <label class="form-label" for="au">Au</label>
    <input type="date" id="au" name="au" class="form-control" value="<?= e($f['au']) ?>" data-auto-submit>
  </div>
  <button class="btn btn-outline-secondary">Filtrer</button>
  <?php if ($filtre): ?><a href="<?= url('/commandes') ?>" class="btn btn-outline-secondary">Réinitialiser</a><?php endif; ?>
  <span id="etat-recherche" class="searching" aria-live="polite"></span>
</form>


<?php if ($f['retard']): ?>
  <p class="alert-box warn"><span aria-hidden="true">⏰</span> <strong><?= e(t('alerte_retard_titre')) ?> :</strong>
    <?= e(t('alerte_retard_def', ['n' => CommandeRepository::JOURS_RETARD])) ?>
    <a href="<?= e(lien_liste('/commandes', $f, ['retard' => 0])) ?>"><?= e(t('voir_toutes')) ?></a></p>
<?php endif; ?>

<?php if ($client): ?>
  <p class="alert-box info"><span aria-hidden="true">ℹ</span> Commandes du client <strong><?= e($client['nom']) ?></strong>.
    <a href="<?= e(lien_liste('/commandes', $f, ['client' => 0])) ?>">Voir tous les clients</a></p>
<?php endif; ?>

<div class="panel">
<?php if (!$commandes): ?>
  <?= $filtre
      ? etat_vide('Aucune commande ne correspond', 'Aucune commande pour ces critères. Élargissez la période ou changez le statut.', url('/commandes'), 'Effacer les filtres')
      : etat_vide('Aucune commande pour le moment', 'Créez la première commande pour suivre la coupe et la livraison.', url('/commandes/nouvelle')) ?>
<?php else: ?>
  <table>
    <thead>
      <tr>
        <?= th_tri('/commandes', $f, 'numero', 'N°') ?>
        <?= th_tri('/commandes', $f, 'date', 'Date') ?>
        <?= th_tri('/commandes', $f, 'client', 'Client') ?>
        <?php if (est_gestionnaire()): ?><th>Vendeur</th><?php endif; ?>
        <th class="num">Lignes</th>
        <?= th_tri('/commandes', $f, 'statut', 'Statut') ?>
        <?= th_tri('/commandes', $f, 'montant', 'Montant', 'num') ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($commandes as $k): ?>
      <tr>
        <td><a href="<?= url('/commandes/' . $k['id_commande']) ?>"><strong><?= e($k['numero_commande']) ?></strong></a></td>
        <td><?= format_date($k['date_commande']) ?></td>
        <td><?= $nomClient($k) ?></td>
        <?php if (est_gestionnaire()): ?><td><?= e(trim($k['vendeur_prenom'] . ' ' . $k['vendeur_nom'])) ?></td><?php endif; ?>
        <td class="num"><?= (int)$k['nb_lignes'] ?></td>
        <td><?= badge_statut($k['statut']) ?></td>
        <td class="num"><?= format_ar($k['montant_total']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="<?= est_gestionnaire() ? 6 : 5 ?>">Total des <?= (int)$totaux['nb'] ?> commandes filtrées (toutes pages)</td>
        <td class="num"><?= format_ar($totaux['montant']) ?></td>
      </tr>
    </tfoot>
  </table>
<?php endif; ?>
</div>
<?= pagination('/commandes', $f, $page, $nbPages) ?>
