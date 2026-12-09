<div class="panel panel-pad text-center">
  <div class="empty">
    <div class="sw" aria-hidden="true"></div>
    <h3><span aria-hidden="true">🔍</span> Page introuvable (404)</h3>
    <p>Cette adresse ne correspond à aucun écran, ou l'élément demandé n'existe pas (ou plus).</p>
    <a href="<?= url(Garde::estConnecte() ? chemin_accueil() : '/connexion') ?>" class="btn btn-primary">Retour à l'accueil</a>
  </div>
</div>
