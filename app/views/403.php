<div class="panel panel-pad text-center">
  <div class="empty">
    <h3><span aria-hidden="true">⛔</span> Accès refusé (403)</h3>
    <p><?= e($message ?? "Votre compte n'a pas le droit d'effectuer cette action. Demandez à un administrateur si vous pensez que c'est une erreur.") ?></p>
    <a href="<?= url('/dashboard') ?>" class="btn btn-primary">Retour au tableau de bord</a>
  </div>
</div>
