<?php if ($message): ?>
  <div class="alert alert-<?= $message[0] ?>"><?= e($message[1]) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header"><h4 class="mb-0">Client n° <?= $client['id_client'] ?></h4></div>
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3">Nom</dt>        <dd class="col-sm-9"><?= e($client['nom']) ?></dd>
      <dt class="col-sm-3">Prénom</dt>     <dd class="col-sm-9"><?= e($client['prenom']) ?></dd>
      <dt class="col-sm-3">Téléphone</dt>  <dd class="col-sm-9"><?= e($client['telephone']) ?></dd>
      <dt class="col-sm-3">Email</dt>      <dd class="col-sm-9"><?= e($client['email']) ?></dd>
      <dt class="col-sm-3">Adresse</dt>    <dd class="col-sm-9"><?= e($client['adresse']) ?></dd>
      <dt class="col-sm-3">Créé le</dt>    <dd class="col-sm-9"><?= e($client['date_creation']) ?></dd>
    </dl>
  </div>
  <div class="card-footer d-flex gap-2">
    <a href="<?= url('/clients') ?>" class="btn btn-secondary">Retour</a>
    <a href="<?= url('/clients/' . $client['id_client'] . '/modifier') ?>" class="btn btn-primary">Modifier</a>


    <?php if ((int)($_SESSION['user']['id_role'] ?? 0) === 1): ?>
      <form method="post" action="<?= url('/clients/' . $client['id_client'] . '/supprimer') ?>"
            onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');">
        <button type="submit" class="btn btn-danger">Supprimer</button>
      </form>
    <?php endif; ?>
  </div>
</div>
