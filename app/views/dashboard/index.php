<?php
$lien = function ($f) { return lien_liste('/commandes', $f); };
$points = $serie['points'];
$max = max(1, max(array_column($points, 'ca')));
$n = count($points);
// Graphique en barres SVG : une barre par jour (ou par mois), hauteur = chiffre d'affaires
$L = 760; $H = 240; $g = 62; $b = 28; $h = 12;
$larg = ($L - $g - 10) / max(1, $n);
$pas = max(1, (int)ceil($n / 12));        // n'affiche qu'une étiquette sur « pas »
$echelle = function ($v) use ($max, $H, $b, $h) { return $H - $b - ($v / $max) * ($H - $b - $h); };
$abrege = function ($v) { return $v >= 1000000 ? round($v / 1000000, 1) . ' M' : ($v >= 1000 ? round($v / 1000) . ' k' : (string)round($v)); };
?>
<div class="top">
  <div>
    <h2>Bonjour <?= e($_SESSION['user']['nom']) ?></h2>
    <p class="muted mb-0"><?= est_admin() ? 'Vue de toute la boutique.' : 'Vos ventes uniquement.' ?> Chiffres calculés le <?= e($genereLe) ?>.</p>
  </div>
  <a href="<?= url('/commandes/nouvelle') ?>" class="btn btn-primary">+ Nouvelle commande</a>
</div>

<form method="get" action="<?= url('/dashboard') ?>" class="filters">
  <div>
    <label class="form-label" for="periode">Période</label>
    <select id="periode" name="periode" class="form-select" data-auto-submit>
      <?php foreach ($periodes as $cle => $libelle): ?>
        <option value="<?= $cle ?>" <?= $periode === $cle ? 'selected' : '' ?>><?= e($libelle) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <?php if ($periode === 'perso'): ?>
    <div><label class="form-label" for="du">Du</label><input type="date" id="du" name="du" value="<?= e($du) ?>" class="form-control"></div>
    <div><label class="form-label" for="au">Au</label><input type="date" id="au" name="au" value="<?= e($au) ?>" class="form-control"></div>
    <button class="btn btn-outline-secondary">Appliquer</button>
  <?php endif; ?>
</form>

<div class="kpis">
  <a class="kpi" href="<?= e($lien($fJour)) ?>">
    <div class="lab">Commandes du jour</div>
    <div class="val"><?= (int)$jour['nb'] ?></div>
    <div class="sub">Aujourd'hui (<?= date('d/m/Y') ?>), tous statuts · <?= format_ar($jour['montant']) ?> → voir la liste</div>
  </a>
  <a class="kpi" href="<?= e($lien($fCa)) ?>">
    <div class="lab">Chiffre d'affaires</div>
    <div class="val"><?= format_ar($ca['montant']) ?></div>
    <div class="sub">Du <?= format_date($du, false) ?> au <?= format_date($au, false) ?> · <?= (int)$ca['nb'] ?> commandes validées ou livrées → voir la liste</div>
  </a>
  <a class="kpi" href="<?= e($lien($fAttente)) ?>">
    <div class="lab">Commandes en attente</div>
    <div class="val"><?= (int)$attente['nb'] ?></div>
    <div class="sub">Brouillons + validées non livrées (toutes dates) · <?= format_ar($attente['montant']) ?> → voir la liste</div>
  </a>
</div>

<div class="cols">
  <div class="panel panel-pad">
    <h3 class="h5 mb-1">Évolution du chiffre d'affaires</h3>
    <p class="muted small">Par <?= $serie['parMois'] ? 'mois' : 'jour' ?>, commandes validées et livrées. La somme des barres est égale à l'indicateur « Chiffre d'affaires ».</p>
    <svg class="chart" viewBox="0 0 <?= $L ?> <?= $H ?>" role="img" aria-label="Chiffre d'affaires par <?= $serie['parMois'] ? 'mois' : 'jour' ?> du <?= format_date($du, false) ?> au <?= format_date($au, false) ?>">
      <?php foreach ([0, 0.5, 1] as $r): $y = $echelle($max * $r); ?>
        <line x1="<?= $g ?>" x2="<?= $L - 10 ?>" y1="<?= $y ?>" y2="<?= $y ?>" stroke="#d9dde6" stroke-width="1"/>
        <text x="<?= $g - 6 ?>" y="<?= $y + 4 ?>" text-anchor="end"><?= $abrege($max * $r) ?></text>
      <?php endforeach; ?>
      <?php foreach ($points as $i => $p):
        $x = $g + $i * $larg; $y = $echelle($p['ca']); ?>
        <rect x="<?= round($x + $larg * 0.15, 1) ?>" y="<?= round($y, 1) ?>" width="<?= round(max(1, $larg * 0.7), 1) ?>" height="<?= round($H - $b - $y, 1) ?>"
              fill="<?= $p['cle'] === date($serie['parMois'] ? 'Y-m' : 'Y-m-d') ? '#e0a526' : '#34437a' ?>" rx="2">
          <title><?= e($p['libelle']) ?> : <?= e(format_ar($p['ca'])) ?></title>
        </rect>
        <?php if ($i % $pas === 0): ?>
          <text x="<?= round($x + $larg / 2, 1) ?>" y="<?= $H - 8 ?>" text-anchor="middle"><?= e($p['libelle']) ?></text>
        <?php endif; ?>
      <?php endforeach; ?>
    </svg>
  </div>

  <div class="panel panel-pad">
    <h3 class="h5">Alertes de stock</h3>
    <?php if (!$stockBas): ?>
      <p class="muted mb-0">✔ Aucun tissu sous son seuil d'alerte.</p>
    <?php else: ?>
      <ul class="list-unstyled mb-3">
        <?php foreach ($stockBas as $p): ?>
          <li class="mb-2"><span class="tag t-low">⚠ stock bas</span>
            <a href="<?= url('/produits/' . $p['id_produit']) ?>"><?= e($p['nom']) ?></a>
            <span class="muted small">— <?= format_m($p['quantite_stock']) ?> (seuil <?= format_m($p['seuil_alerte']) ?>)</span></li>
        <?php endforeach; ?>
      </ul>
      <a href="<?= url('/produits?stock_bas=1') ?>">Voir tous les tissus en stock bas</a>
    <?php endif; ?>
    <hr>
    <h3 class="h6">Raccourcis</h3>
    <div class="d-grid gap-2">
      <a href="<?= url('/commandes?statut=brouillon') ?>" class="btn btn-outline-secondary">Brouillons à valider</a>
      <a href="<?= url('/commandes?statut=validee') ?>" class="btn btn-outline-secondary">Commandes à livrer</a>
      <a href="<?= url('/clients/nouveau') ?>" class="btn btn-outline-secondary">Ajouter un client</a>
    </div>
  </div>
</div>
