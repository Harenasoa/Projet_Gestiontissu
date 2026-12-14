<?php
$filtre = $f['q'] !== '' || $f['statut'] !== '' || $f['du'] !== '' || $f['au'] !== '' || $f['client'] || $f['retard'];
$nomClient = function ($k) {
    $nom = e(trim($k['client_nom'] . ' ' . $k['client_prenom']));
    return $k['client_supprime'] ? '<span class="supprime">' . $nom . ' (supprimé)</span>' : $nom;
};
$gestion = est_gestionnaire();
?>
<header class="ph">
  <h2 class="stitch">Commandes</h2><span class="cnt">(<?= (int)$totaux['nb'] ?>)</span>
  <div class="ph-act"><a href="<?= url('/commandes/nouvelle') ?>" class="btn">Nouvelle commande</a></div>
</header>

<?php if (!$gestion): ?>
  <p class="lead">Vous voyez uniquement les commandes que vous avez créées.</p>
<?php endif; ?>

<form method="get" action="<?= url('/commandes') ?>" class="panel filt grid5" role="search">
  <input type="hidden" name="tri" value="<?= e($f['tri']) ?>">
  <input type="hidden" name="dir" value="<?= e($f['dir']) ?>">
  <?php if ($f['client']): ?><input type="hidden" name="client" value="<?= (int)$f['client'] ?>"><?php endif; ?>
  <?php if ($f['retard']): ?><input type="hidden" name="retard" value="1"><?php endif; ?>
  <label class="f" for="q">Rechercher
    <input type="search" id="q" name="q" placeholder="Numéro ou client" value="<?= e($f['q']) ?>"
           data-search="etat-recherche" <?= $f['q'] !== '' ? 'autofocus' : '' ?>>
  </label>
  <label class="f" for="statut">Statut
    <select id="statut" name="statut" data-auto-submit>
      <option value="">Tous</option>
      <?php foreach (CommandeRepository::FILTRES_STATUT as $cle => $s): ?>
        <option value="<?= $cle ?>" <?= $f['statut'] === $cle ? 'selected' : '' ?>><?= e($s[0]) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="f" for="du">Du<input type="date" id="du" name="du" value="<?= e($f['du']) ?>" data-auto-submit></label>
  <label class="f" for="au">Au<input type="date" id="au" name="au" value="<?= e($f['au']) ?>" data-auto-submit></label>
  <div class="acts end">
    <button class="b2">Filtrer</button>
    <?php if ($filtre): ?><a href="<?= url('/commandes') ?>" class="b2">Effacer</a><?php endif; ?>
    <span id="etat-recherche" class="kd" aria-live="polite"></span>
  </div>
</form>

<?php if ($f['retard']): ?>
  <div class="info warn"><span><span aria-hidden="true">⏰</span> <strong><?= e(t('alerte_retard_titre')) ?> :</strong>
    <?= e(t('alerte_retard_def', ['n' => CommandeRepository::JOURS_RETARD])) ?></span>
    <a class="ghost" href="<?= e(lien_liste('/commandes', $f, ['retard' => 0])) ?>"><?= e(t('voir_toutes')) ?></a></div>
<?php endif; ?>

<?php if ($client): ?>
  <div class="info"><span>Commandes du client <strong><?= e($client['nom']) ?></strong>.</span>
    <a class="ghost" href="<?= e(lien_liste('/commandes', $f, ['client' => 0])) ?>">Voir tous les clients</a></div>
<?php endif; ?>

<?php if (!$commandes): ?>
  <div class="panel">
    <?= $filtre
        ? etat_vide('Aucune commande', 'Aucune commande pour ces critères. Élargissez la période ou changez le statut.', url('/commandes'), 'Effacer les filtres')
        : etat_vide('Aucune commande pour le moment', 'Créez la première commande pour suivre la coupe et la livraison.', url('/commandes/nouvelle'), 'Nouvelle commande') ?>
  </div>
<?php else: ?>
  <div class="panel tw">
    <table>
      <thead>
        <tr>
          <?= th_tri('/commandes', $f, 'numero', 'N°') ?>
          <?= th_tri('/commandes', $f, 'client', 'Client') ?>
          <?= th_tri('/commandes', $f, 'date', 'Date') ?>
          <?php if ($gestion): ?><th>Vendeur</th><?php endif; ?>
          <?= th_tri('/commandes', $f, 'montant', 'Total', 'r') ?>
          <?= th_tri('/commandes', $f, 'statut', 'Statut') ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($commandes as $i => $k): ?>
        <tr style="animation-delay: <?= 0.05 + $i * 0.05 ?>s">
          <td><a href="<?= url('/commandes/' . $k['id_commande']) ?>"><?= e($k['numero_commande']) ?></a></td>
          <td><?= $nomClient($k) ?></td>
          <td><?= format_date($k['date_commande'], false) ?></td>
          <?php if ($gestion): ?><td><?= e(trim($k['vendeur_prenom'] . ' ' . $k['vendeur_nom'])) ?></td><?php endif; ?>
          <td class="r nw"><?= format_ar($k['montant_total']) ?></td>
          <td><?= badge_statut($k['statut']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="<?= $gestion ? 4 : 3 ?>">Total des <?= (int)$totaux['nb'] ?> commandes filtrées (toutes pages)</td>
          <td class="r nw"><?= format_ar($totaux['montant']) ?></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
  <?= pagination('/commandes', $f, $page, $nbPages) ?>
<?php endif; ?>
