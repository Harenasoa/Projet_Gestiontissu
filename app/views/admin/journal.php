<div class="top"><h2>Journal <span class="count">(<?= (int)$total ?>)</span></h2></div>
<p class="muted">Actions sensibles : connexions échouées, suppressions, changements de rôle, comptes. Aucun mot de passe ni jeton n'y est écrit.</p>

<form method="get" action="<?= url('/admin/journal') ?>" class="filters">
  <div>
    <label class="form-label" for="action">Action</label>
    <select id="action" name="action" class="form-select">
      <option value="">Toutes</option>
      <?php foreach (Journal::ACTIONS as $code => $libelle): ?>
        <option value="<?= $code ?>" <?= $f['action'] === $code ? 'selected' : '' ?>><?= e($libelle) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="form-label" for="user">Utilisateur</label>
    <select id="user" name="user" class="form-select">
      <option value="">Tous</option>
      <?php foreach ($utilisateurs as $u): ?>
        <option value="<?= $u['id_utilisateur'] ?>" <?= $f['user'] === (int)$u['id_utilisateur'] ? 'selected' : '' ?>><?= e(trim($u['prenom'] . ' ' . $u['nom'])) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="form-label" for="du">Du</label>
    <input type="date" id="du" name="du" class="form-control" value="<?= e($f['du']) ?>">
  </div>
  <div>
    <label class="form-label" for="au">Au</label>
    <input type="date" id="au" name="au" class="form-control" value="<?= e($f['au']) ?>">
  </div>
  <div class="align-self-end">
    <button class="btn btn-primary">Filtrer</button>
    <a class="btn btn-outline-secondary" href="<?= url('/admin/journal') ?>">Effacer</a>
  </div>
</form>

<div class="panel">
  <table>
    <thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Cible</th><th>Détail</th></tr></thead>
    <tbody>
      <?php if (!$lignes): ?>
        <tr><td colspan="5"><?= etat_vide('Aucune entrée', 'Aucune action ne correspond à ces filtres.') ?></td></tr>
      <?php endif; ?>
      <?php foreach ($lignes as $l): ?>
        <tr>
          <td><?= format_date($l['date_action']) ?></td>
          <td><?= $l['id_utilisateur'] ? e(trim($l['user_prenom'] . ' ' . $l['user_nom'])) : '<span class="muted">(non connecté)</span>' ?></td>
          <td><?= e(Journal::ACTIONS[$l['action']] ?? $l['action']) ?></td>
          <td><?= e($l['cible']) ?></td>
          <td><?= e($l['detail']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?= pagination('/admin/journal', $f, $page, $nbPages) ?>
