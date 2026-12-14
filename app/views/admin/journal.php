<header class="ph"><h2 class="stitch">Journal</h2><span class="cnt">(<?= (int)$total ?>)</span></header>
<p class="lead">Actions sensibles : connexions échouées, suppressions, changements de rôle, comptes. Aucun mot de passe ni jeton n’y est écrit.</p>

<form method="get" action="<?= url('/admin/journal') ?>" class="panel filt grid5">
  <label class="f" for="action">Action
    <select id="action" name="action">
      <option value="">Toutes</option>
      <?php foreach (Journal::ACTIONS as $code => $libelle): ?>
        <option value="<?= $code ?>" <?= $f['action'] === $code ? 'selected' : '' ?>><?= e($libelle) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="f" for="user">Utilisateur
    <select id="user" name="user">
      <option value="">Tous</option>
      <?php foreach ($utilisateurs as $u): ?>
        <option value="<?= $u['id_utilisateur'] ?>" <?= $f['user'] === (int)$u['id_utilisateur'] ? 'selected' : '' ?>><?= e(trim($u['prenom'] . ' ' . $u['nom'])) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="f" for="du">Du<input type="date" id="du" name="du" value="<?= e($f['du']) ?>"></label>
  <label class="f" for="au">Au<input type="date" id="au" name="au" value="<?= e($f['au']) ?>"></label>
  <div class="acts end">
    <button class="btn">Filtrer</button>
    <a class="b2" href="<?= url('/admin/journal') ?>">Effacer</a>
  </div>
</form>

<div class="panel tw">
  <table>
    <thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Cible</th><th>Détail</th></tr></thead>
    <tbody>
      <?php foreach ($lignes as $i => $l): ?>
        <tr style="animation-delay: <?= 0.05 + $i * 0.03 ?>s">
          <td class="nw"><?= format_date($l['date_action']) ?></td>
          <td><?= $l['id_utilisateur'] ? e(trim($l['user_prenom'] . ' ' . $l['user_nom'])) : '<span class="muted">(non connecté)</span>' ?></td>
          <td><?= e(Journal::ACTIONS[$l['action']] ?? $l['action']) ?></td>
          <td><?= e($l['cible']) ?></td>
          <td><?= e($l['detail']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (!$lignes): ?><?= etat_vide('Aucune entrée', 'Aucune action ne correspond à ces filtres.') ?><?php endif; ?>
</div>
<?= pagination('/admin/journal', $f, $page, $nbPages) ?>
