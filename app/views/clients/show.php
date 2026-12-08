<?php $nomComplet = trim($client['nom'] . ' ' . $client['prenom']); ?>
<div class="top">
  <h2><?= e($nomComplet) ?></h2>
  <div class="d-flex gap-2 flex-wrap">
    <a href="<?= url('/commandes/nouvelle?client=' . $client['id_client']) ?>" class="btn btn-primary">+ Nouvelle commande</a>
    <a href="<?= url('/clients/' . $client['id_client'] . '/modifier') ?>" class="btn btn-outline-secondary">Modifier</a>
  </div>
</div>

<div class="cols">
  <div class="panel">
    <div class="panel-pad pb-2"><h3 class="h5 mb-0">Commandes <?= est_gestionnaire() ? '' : '(les vôtres)' ?></h3></div>
    <?php if (!$commandes): ?>
      <?= etat_vide('Aucune commande', 'Ce client n\'a encore passé aucune commande.', url('/commandes/nouvelle?client=' . $client['id_client']), '+ Créer sa première commande') ?>
    <?php else: ?>
      <table>
        <thead><tr><th>N°</th><th>Date</th><th>Statut</th><th class="num">Montant</th></tr></thead>
        <tbody>
          <?php foreach ($commandes as $k): ?>
            <tr>
              <td><a href="<?= url('/commandes/' . $k['id_commande']) ?>"><?= e($k['numero_commande']) ?></a></td>
              <td><?= format_date($k['date_commande']) ?></td>
              <td><?= badge_statut($k['statut']) ?></td>
              <td class="num"><?= format_ar($k['montant_total']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <div class="panel panel-pad">
    <h3 class="h5">Coordonnées</h3>
    <dl class="dl">
      <dt>Téléphone</dt> <dd><?= e($client['telephone']) ?: '<span class="muted">—</span>' ?></dd>
      <dt>E-mail</dt>    <dd><?= e($client['email']) ?: '<span class="muted">—</span>' ?></dd>
      <dt>Adresse</dt>   <dd><?= e($client['adresse']) ?: '<span class="muted">—</span>' ?></dd>
      <dt>Client depuis</dt> <dd><?= format_date($client['date_creation'], false) ?></dd>
    </dl>
    <div class="form-actions mt-3">
      <a href="<?= e($retour) ?>" class="btn btn-outline-secondary">← Retour à la liste</a>
      <?php if (est_gestionnaire()): ?>
        <form method="post" action="<?= url('/clients/' . $client['id_client'] . '/supprimer') ?>"
              data-confirm="Placer « <?= e($nomComplet) ?> » dans la corbeille ? Ses commandes passées seront conservées.">
          <button type="submit" class="btn btn-outline-danger" data-loading="Suppression…">Supprimer</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
