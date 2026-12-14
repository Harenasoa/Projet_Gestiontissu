<?php
$boutons = function ($type, $id, $libelle) {
    return '<form method="post" action="' . url("/corbeille/$type/$id/restaurer") . '">'
         . '<button class="b2" data-loading="…">Restaurer</button></form> '
         . (!est_admin() ? '' :          // suppression définitive : administrateur seulement
           '<form method="post" action="' . url("/corbeille/$type/$id/definitif") . '" data-confirm="Effacer DÉFINITIVEMENT ' . e($libelle) . ' ? Cette action est irréversible.">'
         . '<button class="btn sm red" data-loading="…">Supprimer définitivement</button></form>');
};
$ligne = function ($i) { return ' style="animation-delay: ' . (0.05 + $i * 0.05) . 's"'; };
?>
<header class="ph"><h2 class="stitch">Corbeille</h2></header>
<div class="info">
  <p>Une suppression place l’élément ici : il disparaît des listes et des recherches.
  La suppression définitive est <strong>bloquée</strong> pour un client ou un tissu présent dans une commande, afin de garder l’historique des ventes juste.
  Une commande effacée définitivement emporte ses lignes.<br>
  <strong>Restauration :</strong> restaurer une commande restaure aussi son client s’il est dans la corbeille ; restaurer un client ne restaure pas ses commandes.
  Chaque restauration et chaque suppression définitive est écrite dans le journal. La corbeille n’est pas vidée automatiquement.</p>
</div>

<h3 class="sec">Clients (<?= count($clients) ?>)</h3>
<?php if (!$clients): ?>
  <div class="panel"><?= etat_vide('Aucun client dans la corbeille', 'Les clients supprimés apparaîtront ici.') ?></div>
<?php else: ?>
  <div class="panel tw"><table>
    <thead><tr><th>Nom</th><th>Téléphone</th><th class="r">Commandes liées</th><th>Supprimé le</th><th></th></tr></thead>
    <tbody><?php foreach ($clients as $i => $c): ?>
      <tr<?= $ligne($i) ?>><td><?= e(trim($c['nom'] . ' ' . $c['prenom'])) ?></td><td><?= e($c['telephone']) ?></td><td class="r"><?= (int)$c['nb_commandes'] ?></td>
          <td><?= format_date($c['deleted_at']) ?></td><td class="r nw"><?= $boutons('client', $c['id_client'], 'le client « ' . $c['nom'] . ' »') ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
<?php endif; ?>

<h3 class="sec">Tissus (<?= count($produits) ?>)</h3>
<?php if (!$produits): ?>
  <div class="panel"><?= etat_vide('Aucun tissu dans la corbeille', 'Les tissus supprimés apparaîtront ici.') ?></div>
<?php else: ?>
  <div class="panel tw"><table>
    <thead><tr><th>Nom</th><th>Catégorie</th><th class="r">Lignes de commande</th><th>Supprimé le</th><th></th></tr></thead>
    <tbody><?php foreach ($produits as $i => $p): ?>
      <tr<?= $ligne($i) ?>><td><?= e($p['nom']) ?></td><td><?= e($p['categorie']) ?></td><td class="r"><?= (int)$p['nb_lignes'] ?></td>
          <td><?= format_date($p['deleted_at']) ?></td><td class="r nw"><?= $boutons('produit', $p['id_produit'], 'le tissu « ' . $p['nom'] . ' »') ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
<?php endif; ?>

<h3 class="sec">Commandes (<?= count($commandes) ?>)</h3>
<?php if (!$commandes): ?>
  <div class="panel"><?= etat_vide('Aucune commande dans la corbeille', 'Les brouillons et commandes annulées supprimés apparaîtront ici.') ?></div>
<?php else: ?>
  <div class="panel tw"><table>
    <thead><tr><th>N°</th><th>Client</th><th>Statut</th><th class="r">Lignes</th><th class="r">Total</th><th>Supprimée le</th><th></th></tr></thead>
    <tbody><?php foreach ($commandes as $i => $k): ?>
      <tr<?= $ligne($i) ?>><td><?= e($k['numero_commande']) ?></td><td><?= e($k['client_nom']) ?></td><td><?= badge_statut($k['statut']) ?></td>
          <td class="r"><?= (int)$k['nb_lignes'] ?></td><td class="r nw"><?= format_ar($k['montant_total']) ?></td>
          <td><?= format_date($k['deleted_at']) ?></td><td class="r nw"><?= $boutons('commande', $k['id_commande'], 'la commande ' . $k['numero_commande']) ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
<?php endif; ?>
