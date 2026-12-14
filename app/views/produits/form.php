<?php
// Champ texte au format de la maquette : <label class="f">Libellé<input><small>aide</small></label>
$champ = function ($nom, $label, $aide = '', $attrs = '') use ($valeurs, $erreurs) {
    return '<label class="f" for="' . $nom . '">' . e($label)
         . '<input id="' . $nom . '" name="' . $nom . '" class="' . classe_invalide($erreurs, $nom) . '" value="' . e($valeurs[$nom] ?? '') . '" ' . $attrs
         . (isset($erreurs[$nom]) ? ' aria-invalid="true" aria-describedby="err-' . $nom . '"' : '') . '>'
         . ($aide ? '<small>' . e($aide) . '</small>' : '')
         . erreur_champ($erreurs, $nom) . '</label>';
};
$liste = function ($nom, $label, $options, $cle, $libelle, $obligatoire) use ($valeurs, $erreurs) {
    $html = '<label class="f" for="' . $nom . '">' . e($label)
          . '<select id="' . $nom . '" name="' . $nom . '" class="' . classe_invalide($erreurs, $nom) . '">'
          . '<option value="">' . ($obligatoire ? '— Choisir —' : '— Aucune —') . '</option>';
    foreach ($options as $o) {
        $sel = (int)($valeurs[$nom] ?? 0) === (int)$o[$cle] ? ' selected' : '';
        $html .= '<option value="' . (int)$o[$cle] . '"' . $sel . '>' . e($o[$libelle]) . '</option>';
    }
    return $html . '</select>' . erreur_champ($erreurs, $nom) . '</label>';
};
?>
<header class="ph"><h2 class="stitch"><?= titre_cousu($titre) ?></h2></header>

<form method="post" action="<?= e($action) ?>" class="panel form g2" novalidate>
  <?= champ_cle_envoi() ?>
  <?= $champ('nom', 'Nom *', '', 'maxlength="80" required') ?>
  <?= $liste('id_category', 'Catégorie *', $categories, 'id_categorie', 'nom', true) ?>
  <?= $liste('id_couleur', 'Couleur', $couleurs, 'id_couleur', 'libelle', false) ?>
  <?= $liste('id_matiere', 'Matière', $matieres, 'id_matiere', 'libelle', false) ?>
  <?= $champ('prix_unitaire', 'Prix au mètre (Ar) *', 'Ex : 12500', 'inputmode="decimal"') ?>
  <?= $champ('quantite_stock', 'Stock (m) *', 'Mètres disponibles', 'inputmode="decimal"') ?>
  <?= $champ('seuil_alerte', 'Seuil d’alerte (m)', 'Alerte en dessous de ce stock', 'inputmode="decimal"') ?>
  <div class="full">
    <label class="f" for="description">Description
      <textarea id="description" name="description" rows="3" maxlength="255" class="<?= classe_invalide($erreurs, 'description') ?>"><?= e($valeurs['description'] ?? '') ?></textarea>
      <?= erreur_champ($erreurs, 'description') ?>
    </label>
  </div>
  <?php if (!empty($valeurs['id_produit'])): ?>
    <p class="full lead sm note">Changer le prix ne modifie pas les commandes déjà passées : chaque ligne garde le prix du jour de la vente.</p>
  <?php endif; ?>
  <div class="full acts">
    <button type="submit" class="btn">Enregistrer</button>
    <a href="<?= e($retour) ?>" class="b2">Annuler</a>
  </div>
</form>
