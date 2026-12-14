<header class="ph"><h2 class="stitch">Utilisateurs</h2><span class="cnt">(<?= count($utilisateurs) ?>)</span></header>
<p class="lead">Administrateur : gère les comptes et les rôles, consulte le journal et vide la corbeille. Gestionnaire : gère les tissus, les catégories, les statuts des commandes et la corbeille. Utilisateur : gère les clients et ses propres commandes.</p>

<div class="panel tw">
  <table>
    <thead><tr><th>Nom</th><th>E-mail</th><th>Inscrit le</th><th class="r">Commandes</th><th>Rôle</th></tr></thead>
    <tbody>
      <?php foreach ($utilisateurs as $i => $u): ?>
        <tr style="animation-delay: <?= 0.05 + $i * 0.05 ?>s">
          <td><?= e(trim($u['prenom'] . ' ' . $u['nom'])) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= format_date($u['date_creation'], false) ?></td>
          <td class="r"><?= (int)$u['nb_commandes'] ?></td>
          <td>
            <?php if ((int)$u['id_utilisateur'] === utilisateur_id()): ?>
              <span class="badge"><?= e($u['role']) ?></span> <span class="kd">(vous)</span>
            <?php else: ?>
              <form method="post" action="<?= url('/admin/utilisateurs/' . $u['id_utilisateur'] . '/role') ?>" class="nw"
                    data-confirm="Changer le rôle de <?= e($u['nom']) ?> ?">
                <label class="visually-hidden" for="r<?= $u['id_utilisateur'] ?>">Rôle de <?= e($u['nom']) ?></label>
                <select id="r<?= $u['id_utilisateur'] ?>" name="id_role">
                  <option value="3" <?= (int)$u['id_role'] === 3 ? 'selected' : '' ?>>Utilisateur</option>
                  <option value="2" <?= (int)$u['id_role'] === 2 ? 'selected' : '' ?>>Gestionnaire</option>
                  <option value="1" <?= (int)$u['id_role'] === 1 ? 'selected' : '' ?>>Administrateur</option>
                </select>
                <button class="b2" data-loading="…">Changer</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
