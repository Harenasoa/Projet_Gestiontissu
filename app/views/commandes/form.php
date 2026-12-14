<?php
$erreursLignes = $erreurs['lignes'] ?? [];
// Données des tissus pour le calcul des sous-totaux à l'écran (le serveur recalcule tout)
$prixJs = [];
foreach ($produits as $p) $prixJs[$p['id_produit']] = (float)$p['prix_unitaire'];
$optionsProduits = function ($choisi) use ($produits) {
    $html = '<option value="">Choisir un tissu</option>';
    foreach ($produits as $p) {
        $html .= '<option value="' . (int)$p['id_produit'] . '"' . ((int)$choisi === (int)$p['id_produit'] ? ' selected' : '') . '>'
               . e($p['nom']) . ' (' . e(format_ar($p['prix_unitaire'])) . '/m, stock ' . e(format_m($p['quantite_stock'])) . ')</option>';
    }
    return $html;
};
?>
<header class="ph"><h2 class="stitch">Nouvelle commande</h2></header>

<form method="post" action="<?= url('/commandes') ?>" id="form-commande" class="panel form" novalidate>
  <?= champ_cle_envoi() ?>
  <label class="f" for="id_client" style="max-width:420px">Client *
    <select id="id_client" name="id_client" class="<?= classe_invalide($erreurs, 'id_client') ?>"
            <?= isset($erreurs['id_client']) ? 'aria-invalid="true" aria-describedby="err-id_client"' : '' ?>>
      <option value="">Choisir un client</option>
      <?php foreach ($clients as $c): ?>
        <option value="<?= $c['id_client'] ?>" <?= (int)$valeurs['id_client'] === (int)$c['id_client'] ? 'selected' : '' ?>>
          <?= e(trim($c['nom'] . ' ' . $c['prenom'])) ?><?= $c['telephone'] ? ' (' . e($c['telephone']) . ')' : '' ?>
        </option>
      <?php endforeach; ?>
    </select>
    <small>Client absent ? <a class="ghost" href="<?= url('/clients/nouveau') ?>">Ajoutez-le d’abord</a>.</small>
    <?= erreur_champ($erreurs, 'id_client') ?>
  </label>

  <h3 class="mt">Lignes de la commande</h3>
  <div>
    <div class="lh"><span>Tissu</span><span>Quantité (m)</span><span class="r">Sous-total</span><span></span></div>
    <div id="lignes">
      <?php foreach ($valeurs['lignes'] as $i => $l): ?>
        <div class="line">
          <div>
            <label class="visually-hidden" for="p<?= $i ?>">Tissu</label>
            <select id="p<?= $i ?>" name="lignes[<?= $i ?>][id_produit]" class="js-produit <?= isset($erreursLignes[$i]) ? 'is-invalid' : '' ?>">
              <?= $optionsProduits($l['id_produit'] ?? '') ?>
            </select>
            <?php if (isset($erreursLignes[$i])): ?><small class="err">⚠ <?= e($erreursLignes[$i]) ?></small><?php endif; ?>
          </div>
          <div>
            <label class="visually-hidden" for="q<?= $i ?>">Quantité en mètres</label>
            <input id="q<?= $i ?>" name="lignes[<?= $i ?>][quantite]" class="js-quantite <?= isset($erreursLignes[$i]) ? 'is-invalid' : '' ?>"
                   inputmode="decimal" placeholder="ex : 2,5" value="<?= e($l['quantite'] ?? '') ?>">
          </div>
          <span class="r js-st">—</span>
          <button type="button" class="x js-retirer" aria-label="Retirer la ligne" title="Retirer la ligne">×</button>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if (isset($erreurs['lignes_vide'])): ?><small class="err">⚠ <?= e($erreurs['lignes_vide']) ?></small><?php endif; ?>
  </div>

  <div class="acts sb">
    <button type="button" class="b2" id="ajouter-ligne">Ajouter une ligne</button>
    <p class="total">Total estimé <b id="total">0 Ar</b></p>
  </div>
  <p class="lead sm note">Le prix de chaque tissu est copié dans la ligne à l’enregistrement. La commande est créée en <strong>brouillon</strong> : le stock n’est retiré qu’à la validation.</p>
  <div class="acts">
    <button type="submit" class="btn" data-loading="Enregistrement…">Enregistrer la commande</button>
    <a href="<?= e($retour) ?>" class="b2">Annuler</a>
  </div>
</form>

<template id="modele-ligne">
  <div class="line">
    <div><select name="lignes[__I__][id_produit]" class="js-produit" aria-label="Tissu"><?= $optionsProduits('') ?></select></div>
    <div><input name="lignes[__I__][quantite]" class="js-quantite" inputmode="decimal" placeholder="ex : 2,5" aria-label="Quantité en mètres"></div>
    <span class="r js-st">—</span>
    <button type="button" class="x js-retirer" aria-label="Retirer la ligne" title="Retirer la ligne">×</button>
  </div>
</template>

<script>
(function () {
  var prix = <?= json_encode($prixJs) ?>;
  var zone = document.getElementById('lignes');
  var compteur = zone.children.length;
  var fmt = function (n) { return Math.round(n).toLocaleString('fr-FR').replace(/ | /g, ' ') + ' Ar'; };

  function recalculer() {
    var total = 0;
    zone.querySelectorAll('.line').forEach(function (l) {
      var p = prix[l.querySelector('.js-produit').value];
      var q = parseFloat((l.querySelector('.js-quantite').value || '').replace(',', '.').replace(/\s/g, ''));
      var st = (p && q > 0) ? p * q : 0;
      l.querySelector('.js-st').textContent = st ? fmt(st) : '—';
      total += st;
    });
    document.getElementById('total').textContent = fmt(total);
  }

  document.getElementById('ajouter-ligne').addEventListener('click', function () {
    var html = document.getElementById('modele-ligne').innerHTML.replace(/__I__/g, compteur++);
    zone.insertAdjacentHTML('beforeend', html);
    zone.lastElementChild.querySelector('select').focus();
  });
  zone.addEventListener('click', function (e) {
    if (e.target.classList.contains('js-retirer')) {
      if (zone.querySelectorAll('.line').length > 1) e.target.closest('.line').remove();
      else { e.target.closest('.line').querySelector('select').value = ''; e.target.closest('.line').querySelector('input').value = ''; }
      recalculer();
    }
  });
  zone.addEventListener('input', recalculer);
  zone.addEventListener('change', recalculer);
  recalculer();
})();
</script>
