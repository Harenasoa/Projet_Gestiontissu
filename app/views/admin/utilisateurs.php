<div class="top"><h2>Comptes et rôles <span class="count">(<?= count($utilisateurs) ?>)</span></h2></div>
<div class="panel panel-pad mb-3">
  <ul class="mb-0">
    <li><strong>Utilisateur</strong> : consulte et ajoute/modifie les clients, consulte les tissus, crée des commandes et ne voit que les siennes. Ne change pas les statuts.</li>
    <li><strong>Gestionnaire</strong> : en plus, supprime des clients, gère les tissus et les catégories, voit toutes les commandes, change leur statut (valider, livrer, annuler) et consulte le tableau de bord.</li>
    <li><strong>Administrateur</strong> : en plus, gère les comptes et les rôles, et la corbeille (restauration, suppression définitive).</li>
  </ul>
</div>
<div class="panel">
  <table>
    <thead><tr><th>Nom</th><th>E-mail</th><th>Inscrit le</th><th class="num">Commandes</th><th>Rôle</th></tr></thead>
    <tbody>
      <?php foreach ($utilisateurs as $u): ?>
        <tr>
          <td><?= e(trim($u['prenom'] . ' ' . $u['nom'])) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= format_date($u['date_creation'], false) ?></td>
          <td class="num"><?= (int)$u['nb_commandes'] ?></td>
          <td>
            <?php if ((int)$u['id_utilisateur'] === utilisateur_id()): ?>
              <span class="tag t-new"><?= e($u['role']) ?></span> <span class="muted small">(vous)</span>
            <?php else: ?>
              <form method="post" action="<?= url('/admin/utilisateurs/' . $u['id_utilisateur'] . '/role') ?>" class="d-flex gap-2"
                    data-confirm="Changer le rôle de <?= e($u['nom']) ?> ?">
                <label class="visually-hidden" for="r<?= $u['id_utilisateur'] ?>">Rôle de <?= e($u['nom']) ?></label>
                <select id="r<?= $u['id_utilisateur'] ?>" name="id_role" class="form-select form-select-sm" style="width: auto">
                  <?php foreach (ROLES as $idRole => $libelle): ?>
                    <option value="<?= $idRole ?>" <?= (int)$u['id_role'] === $idRole ? 'selected' : '' ?>><?= e($libelle) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-outline-secondary" data-loading="…">Changer</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
