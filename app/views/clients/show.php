<?php $nomComplet = trim($client['nom'] . ' ' . $client['prenom']); ?>
<header class="ph">
  <h2 class="stitch"><?= titre_cousu($nomComplet) ?></h2>
  <div class="ph-act">
    <a href="<?= url('/clients/' . $client['id_client'] . '/modifier') ?>" class="b2">Modifier</a>
    <a href="<?= url('/commandes/nouvelle?client=' . $client['id_client']) ?>" class="btn">Nouvelle commande</a>
  </div>
</header>

<div class="dash">
  <div>
    <h3 class="sec">Commandes <?= est_gestionnaire() ? '' : '(les vôtres)' ?></h3>
    <?php if (!$commandes): ?>
      <div class="panel"><?= etat_vide('Aucune commande', 'Ce client n’a encore passé aucune commande.', url('/commandes/nouvelle?client=' . $client['id_client']), 'Créer sa première commande') ?></div>
    <?php else: ?>
      <div class="panel tw">
        <table>
          <thead><tr><th>N°</th><th>Date</th><th class="r">Total</th><th>Statut</th></tr></thead>
          <tbody>
            <?php foreach ($commandes as $i => $k): ?>
              <tr style="animation-delay: <?= 0.05 + $i * 0.05 ?>s">
                <td><a href="<?= url('/commandes/' . $k['id_commande']) ?>"><?= e($k['numero_commande']) ?></a></td>
                <td><?= format_date($k['date_commande'], false) ?></td>
                <td class="r nw"><?= format_ar($k['montant_total']) ?></td>
                <td><?= badge_statut($k['statut']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <div class="panel">
    <dl>
      <dt>Téléphone</dt>     <dd><?= e($client['telephone']) ?: '<span class="muted">—</span>' ?></dd>
      <dt>E-mail</dt>        <dd><?= e($client['email']) ?: '<span class="muted">—</span>' ?></dd>
      <dt>Adresse</dt>       <dd><?= e($client['adresse']) ?: '<span class="muted">—</span>' ?></dd>
      <dt>Client depuis</dt> <dd><?= format_date($client['date_creation'], false) ?></dd>
    </dl>
    <div class="acts note mt">
      <a href="<?= e($retour) ?>" class="ghost">Retour à la liste</a>
      <?php if (est_gestionnaire()): ?>
        <form method="post" action="<?= url('/clients/' . $client['id_client'] . '/supprimer') ?>"
              data-confirm="Placer « <?= e($nomComplet) ?> » dans la corbeille ? Ses commandes passées seront conservées.">
          <button type="submit" class="b2 red" data-loading="Suppression…">Supprimer</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
