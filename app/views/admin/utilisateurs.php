<div class="top"><h2>Utilisateurs <span class="count">(<?= count($utilisateurs) ?>)</span></h2></div>
<p class="muted">Administrateur : gère les tissus, les catégories, annule les commandes et accède à la corbeille. Vendeur : gère les clients et ses propres commandes.</p>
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
                  <option value="3" <?= (int)$u['id_role'] === 3 ? 'selected' : '' ?>>Utilisateur</option>
                  <option value="2" <?= (int)$u['id_role'] === 2 ? 'selected' : '' ?>>Gestionnaire</option>
                  <option value="1" <?= (int)$u['id_role'] === 1 ? 'selected' : '' ?>>Administrateur</option>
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
