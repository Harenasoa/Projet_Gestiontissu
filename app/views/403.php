<div class="panel panel-pad text-center">
  <div class="empty">
    <h3><span aria-hidden="true">⛔</span> Accès refusé (403)</h3>
    <p><?= e($message ?? "Votre compte n'a pas le droit d'effectuer cette action. Votre rôle actuel : " . libelle_role(role_actuel()) . ". Demandez à un administrateur si vous pensez que c'est une erreur.") ?></p>
    <a href="<?= url(Garde::estConnecte() ? chemin_accueil() : '/connexion') ?>" class="btn btn-primary">Retour à l'accueil</a>
  </div>
</div>
