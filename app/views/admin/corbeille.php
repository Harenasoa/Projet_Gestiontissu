<?php
$boutons = function ($type, $id, $libelle) {
    return '<form method="post" action="' . url("/corbeille/$type/$id/restaurer") . '">'
         . '<button class="btn btn-sm btn-outline-secondary" data-loading="…">Restaurer</button></form> '
         . (!est_admin() ? '' :          // suppression définitive : administrateur seulement
           '<form method="post" action="' . url("/corbeille/$type/$id/definitif") . '" data-confirm="Effacer DÉFINITIVEMENT ' . e($libelle) . ' ? Cette action est irréversible.">'
         . '<button class="btn btn-sm btn-danger" data-loading="…">Supprimer définitivement</button></form>');
};
?>
<div class="top"><h2>Corbeille</h2></div>
<p class="alert-box info"><span aria-hidden="true">ℹ</span>
  Une suppression normale place l'élément ici (il disparaît des listes et des recherches).
  La suppression définitive est <strong>bloquée</strong> pour un client ou un tissu présent dans une commande, afin de garder l'historique des ventes juste.
  Une commande effacée définitivement emporte ses lignes.<br>
  <strong>Restauration :</strong> restaurer une commande restaure aussi son client s'il est dans la corbeille.
  Restaurer un client ne restaure pas ses commandes. Chaque restauration et chaque suppression définitive est écrite dans le journal.
  La corbeille n'est pas vidée automatiquement.</p>

<h3 class="h5 mt-4">Clients (<?= count($clients) ?>)</h3>
<div class="panel">
  <?php if (!$clients): ?><?= etat_vide('Aucun client dans la corbeille', 'Les clients supprimés apparaîtront ici.') ?><?php else: ?>
  <table>
    <thead><tr><th>Nom</th><th>Téléphone</th><th class="num">Commandes liées</th><th>Supprimé le</th><th></th></tr></thead>
    <tbody><?php foreach ($clients as $c): ?>
      <tr><td><?= e(trim($c['nom'] . ' ' . $c['prenom'])) ?></td><td><?= e($c['telephone']) ?></td><td class="num"><?= (int)$c['nb_commandes'] ?></td>
          <td><?= format_date($c['deleted_at']) ?></td><td class="actions"><?= $boutons('client', $c['id_client'], 'le client « ' . $c['nom'] . ' »') ?></td></tr>
    <?php endforeach; ?></tbody>
  </table><?php endif; ?>
</div>

<h3 class="h5 mt-4">Tissus (<?= count($produits) ?>)</h3>
<div class="panel">
  <?php if (!$produits): ?><?= etat_vide('Aucun tissu dans la corbeille', 'Les tissus supprimés apparaîtront ici.') ?><?php else: ?>
  <table>
    <thead><tr><th>Nom</th><th>Catégorie</th><th class="num">Lignes de commande</th><th>Supprimé le</th><th></th></tr></thead>
    <tbody><?php foreach ($produits as $p): ?>
      <tr><td><?= e($p['nom']) ?></td><td><?= e($p['categorie']) ?></td><td class="num"><?= (int)$p['nb_lignes'] ?></td>
          <td><?= format_date($p['deleted_at']) ?></td><td class="actions"><?= $boutons('produit', $p['id_produit'], 'le tissu « ' . $p['nom'] . ' »') ?></td></tr>
    <?php endforeach; ?></tbody>
  </table><?php endif; ?>
</div>

<h3 class="h5 mt-4">Commandes (<?= count($commandes) ?>)</h3>
<div class="panel">
  <?php if (!$commandes): ?><?= etat_vide('Aucune commande dans la corbeille', 'Les brouillons et commandes annulées supprimés apparaîtront ici.') ?><?php else: ?>
  <table>
    <thead><tr><th>N°</th><th>Client</th><th>Statut</th><th class="num">Lignes</th><th class="num">Montant</th><th>Supprimée le</th><th></th></tr></thead>
    <tbody><?php foreach ($commandes as $k): ?>
      <tr><td><?= e($k['numero_commande']) ?></td><td><?= e($k['client_nom']) ?></td><td><?= badge_statut($k['statut']) ?></td>
          <td class="num"><?= (int)$k['nb_lignes'] ?></td><td class="num"><?= format_ar($k['montant_total']) ?></td>
          <td><?= format_date($k['deleted_at']) ?></td><td class="actions"><?= $boutons('commande', $k['id_commande'], 'la commande ' . $k['numero_commande']) ?></td></tr>
    <?php endforeach; ?></tbody>
  </table><?php endif; ?>
</div>
