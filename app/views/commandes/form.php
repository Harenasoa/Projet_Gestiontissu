<?php
$erreursLignes = $erreurs['lignes'] ?? [];
// Données des tissus pour le calcul des sous-totaux à l'écran (le serveur recalcule tout)
$prixJs = [];
foreach ($produits as $p) $prixJs[$p['id_produit']] = (float)$p['prix_unitaire'];
$optionsProduits = function ($choisi) use ($produits) {
    $html = '<option value="">— Choisir un tissu —</option>';
    foreach ($produits as $p) {
        $html .= '<option value="' . (int)$p['id_produit'] . '"' . ((int)$choisi === (int)$p['id_produit'] ? ' selected' : '') . '>'
               . e($p['nom']) . ' – ' . e(format_ar($p['prix_unitaire'])) . '/m (stock ' . e(format_m($p['quantite_stock'])) . ')</option>';
    }
    return $html;
};
?>
<div class="top"><h2>Nouvelle commande</h2></div>

<div class="panel panel-pad" style="max-width: 860px">
  <form method="post" action="<?= url('/commandes') ?>" id="form-commande" novalidate>
      <?= champ_cle_envoi() ?>

    <div class="mb-4" style="max-width: 420px">
      <label class="form-label" for="id_client">Client *</label>
      <select id="id_client" name="id_client" class="form-select <?= classe_invalide($erreurs, 'id_client') ?>"
              <?= isset($erreurs['id_client']) ? 'aria-invalid="true" aria-describedby="err-id_client"' : '' ?>>
        <option value="">Choisir un client</option>
        <?php foreach ($clients as $c): ?>
          <option value="<?= $c['id_client'] ?>" <?= (int)$valeurs['id_client'] === (int)$c['id_client'] ? 'selected' : '' ?>>
            <?= e(trim($c['nom'] . ' ' . $c['prenom'])) ?><?= $c['telephone'] ? ' – ' . e($c['telephone']) : '' ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?= erreur_champ($erreurs, 'id_client') ?>
      <div class="form-text">Client absent ? <a href="<?= url('/clients/nouveau') ?>">Ajoutez-le d'abord</a>.</div>
    </div>

    <h3 class="h6">Lignes de la commande</h3>
    <div class="ligne muted small d-none d-md-grid"><span>Tissu</span><span>Quantité (m)</span><span class="text-end">Sous-total</span><span></span></div>
    <div id="lignes">
      <?php foreach ($valeurs['lignes'] as $i => $l): ?>
        <div class="ligne">
          <div>
            <label class="visually-hidden" for="p<?= $i ?>">Tissu</label>
            <select id="p<?= $i ?>" name="lignes[<?= $i ?>][id_produit]" class="form-select js-produit <?= isset($erreursLignes[$i]) ? 'is-invalid' : '' ?>">
              <?= $optionsProduits($l['id_produit'] ?? '') ?>
            </select>
            <?php if (isset($erreursLignes[$i])): ?><div class="invalid-feedback d-block">⚠ <?= e($erreursLignes[$i]) ?></div><?php endif; ?>
          </div>
          <div>
            <label class="visually-hidden" for="q<?= $i ?>">Quantité en mètres</label>
            <input id="q<?= $i ?>" name="lignes[<?= $i ?>][quantite]" class="form-control js-quantite <?= isset($erreursLignes[$i]) ? 'is-invalid' : '' ?>"
                   inputmode="decimal" placeholder="ex : 2,5" value="<?= e($l['quantite'] ?? '') ?>">
          </div>
          <div class="st js-st">—</div>
          <button type="button" class="btn btn-outline-danger js-retirer" aria-label="Retirer cette ligne" title="Retirer cette ligne">×</button>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if (isset($erreurs['lignes_vide'])): ?><div class="invalid-feedback d-block mb-2">⚠ <?= e($erreurs['lignes_vide']) ?></div><?php endif; ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2 mb-4">
      <button type="button" class="btn btn-outline-secondary" id="ajouter-ligne">+ Ajouter une ligne</button>
      <div class="fs-5">Total estimé : <strong id="total">0 Ar</strong></div>
    </div>
    <p class="muted small">Le prix de chaque tissu est copié dans la ligne au moment de l'enregistrement. La commande est créée en <strong>brouillon</strong> : le stock n'est retiré qu'à la validation.</p>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary" data-loading="Enregistrement…">Enregistrer la commande</button>
      <a href="<?= e($retour) ?>" class="btn btn-outline-secondary">Annuler</a>
    </div>
  </form>
</div>

<template id="modele-ligne">
  <div class="ligne">
    <div><select name="lignes[__I__][id_produit]" class="form-select js-produit" aria-label="Tissu"><?= $optionsProduits('') ?></select></div>
    <div><input name="lignes[__I__][quantite]" class="form-control js-quantite" inputmode="decimal" placeholder="ex : 2,5" aria-label="Quantité en mètres"></div>
    <div class="st js-st">—</div>
    <button type="button" class="btn btn-outline-danger js-retirer" aria-label="Retirer cette ligne" title="Retirer cette ligne">×</button>
  </div>
</template>

<script>
(function () {
  var prix = <?= json_encode($prixJs) ?>;
  var zone = document.getElementById('lignes');
  var compteur = zone.children.length;
  var fmt = function (n) { return Math.round(n).toLocaleString('fr-FR').replace(/ | /g, ' ') + ' Ar'; };

  function recalculer() {
    var total = 0;
    zone.querySelectorAll('.ligne').forEach(function (l) {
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
      if (zone.querySelectorAll('.ligne').length > 1) e.target.closest('.ligne').remove();
      else { e.target.closest('.ligne').querySelector('select').value = ''; e.target.closest('.ligne').querySelector('input').value = ''; }
      recalculer();
    }
  });
  zone.addEventListener('input', recalculer);
  zone.addEventListener('change', recalculer);
  recalculer();
})();
</script>
