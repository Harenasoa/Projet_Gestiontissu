<div class="panel panel-pad text-center">
  <div class="empty">
    <h3><span aria-hidden="true">⚠</span> Une erreur est survenue</h3>
    <p>L'action n'a pas pu aboutir. Réessayez dans un instant ; si le problème continue, prévenez l'administrateur.</p>
    <a href="<?= url(Garde::estConnecte() ? chemin_accueil() : '/connexion') ?>" class="btn btn-primary">Retour à l'accueil</a>
  </div>
</div>
