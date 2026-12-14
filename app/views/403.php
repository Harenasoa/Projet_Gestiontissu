<div class="panel" style="max-width:640px;margin:6vh auto 0">
  <div class="empty">
    <div class="emsw" aria-hidden="true"></div>
    <h3><span aria-hidden="true">⛔</span> Accès refusé (403)</h3>
    <p><?= e($message ?? "Votre compte n'a pas le droit d'effectuer cette action. Demandez à un administrateur si vous pensez que c'est une erreur.") ?></p>
    <p style="margin-top:18px"><a href="<?= url('/') ?>" class="btn">Retour à l’accueil</a></p>
  </div>
</div>
