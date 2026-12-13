<?php
$champ = function ($nom, $label, $aide = '', $attrs = '') use ($valeurs, $erreurs) {
    return '<label class="form-label" for="' . $nom . '">' . e($label) . '</label>'
         . '<input id="' . $nom . '" name="' . $nom . '" class="form-control ' . classe_invalide($erreurs, $nom) . '" value="' . e($valeurs[$nom] ?? '') . '" ' . $attrs
         . (isset($erreurs[$nom]) ? ' aria-invalid="true" aria-describedby="err-' . $nom . '"' : '') . '>'
         . ($aide ? '<div class="form-text">' . e($aide) . '</div>' : '')
         . erreur_champ($erreurs, $nom);
};
$liste = function ($nom, $label, $options, $cle, $libelle, $obligatoire) use ($valeurs, $erreurs) {
    $html = '<label class="form-label" for="' . $nom . '">' . e($label) . '</label>'
          . '<select id="' . $nom . '" name="' . $nom . '" class="form-select ' . classe_invalide($erreurs, $nom) . '">'
          . '<option value="">' . ($obligatoire ? '— Choisir —' : '— Aucune —') . '</option>';
    foreach ($options as $o) {
        $sel = (int)($valeurs[$nom] ?? 0) === (int)$o[$cle] ? ' selected' : '';
        $html .= '<option value="' . (int)$o[$cle] . '"' . $sel . '>' . e($o[$libelle]) . '</option>';
    }
    return $html . '</select>' . erreur_champ($erreurs, $nom);
};
?>
<div class="top"><h2><?= e($titre) ?></h2></div>
<div class="panel panel-pad" style="max-width: 760px">
  <form method="post" action="<?= e($action) ?>" novalidate>
      <?= champ_cle_envoi() ?>
    <div class="mb-3"><?= $champ('nom', 'Nom du tissu *', '', 'maxlength="80" required') ?></div>
    <div class="row g-3 mb-3">
      <div class="col-md-4"><?= $liste('id_category', 'Catégorie *', $categories, 'id_categorie', 'nom', true) ?></div>
      <div class="col-md-4"><?= $liste('id_couleur', 'Couleur', $couleurs, 'id_couleur', 'libelle', false) ?></div>
      <div class="col-md-4"><?= $liste('id_matiere', 'Matière', $matieres, 'id_matiere', 'libelle', false) ?></div>
    </div>
    <div class="row g-3 mb-3">
      <div class="col-md-4"><?= $champ('prix_unitaire', 'Prix au mètre (Ar) *', 'Ex : 12500', 'inputmode="decimal"') ?></div>
      <div class="col-md-4"><?= $champ('quantite_stock', 'Stock (mètres) *', 'Mètres disponibles', 'inputmode="decimal"') ?></div>
      <div class="col-md-4"><?= $champ('seuil_alerte', 'Seuil « stock bas »', 'Alerte en dessous de ce stock', 'inputmode="decimal"') ?></div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="description">Description</label>
      <textarea id="description" name="description" rows="3" maxlength="255" class="form-control <?= classe_invalide($erreurs, 'description') ?>"><?= e($valeurs['description'] ?? '') ?></textarea>
      <?= erreur_champ($erreurs, 'description') ?>
    </div>
    <?php if (!empty($valeurs['id_produit'])): ?>
      <p class="alert-box info"><span aria-hidden="true">ℹ</span> Changer le prix ne modifie pas les commandes déjà passées : chaque ligne garde le prix du jour de la vente.</p>
    <?php endif; ?>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Enregistrer</button>
      <a href="<?= e($retour) ?>" class="btn btn-outline-secondary">Annuler</a>
    </div>
  </form>
</div>
