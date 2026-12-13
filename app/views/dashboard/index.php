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
    <h2><?= e(t('bonjour', ['nom' => $_SESSION['user']['nom']])) ?></h2>
    <p class="muted mb-0"><?= e(est_admin() ? t('vue_boutique') : t('vue_vendeur')) ?> <?= e(t('calcules_le', ['date' => $genereLe])) ?></p>
  </div>
  <a href="<?= url('/commandes/nouvelle') ?>" class="btn btn-primary"><?= e(t('nouvelle_commande')) ?></a>
</div>

<form method="get" action="<?= url('/dashboard') ?>" class="filters">
  <div>
    <label class="form-label" for="periode"><?= e(t('periode')) ?></label>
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
    <div class="lab"><?= e(t('kpi_jour')) ?></div>
    <div class="val"><?= (int)$jour['nb'] ?></div>
    <div class="sub">Aujourd'hui (<?= date('d/m/Y') ?>), tous statuts · <?= format_ar($jour['montant']) ?> → <?= e(t('voir_liste')) ?></div>
  </a>
  <a class="kpi" href="<?= e($lien($fCa)) ?>">
    <div class="lab"><?= e(t('kpi_ca')) ?></div>
    <div class="val"><?= format_ar($ca['montant']) ?></div>
    <div class="sub">Du <?= format_date($du, false) ?> au <?= format_date($au, false) ?> · <?= (int)$ca['nb'] ?> commandes validées ou livrées → <?= e(t('voir_liste')) ?></div>
  </a>
  <a class="kpi" href="<?= e($lien($fAttente)) ?>">
    <div class="lab"><?= e(t('kpi_attente')) ?></div>
    <div class="val"><?= (int)$attente['nb'] ?></div>
    <div class="sub">Brouillons + validées non livrées (toutes dates) · <?= format_ar($attente['montant']) ?> → <?= e(t('voir_liste')) ?></div>
  </a>
</div>

<div class="cols">
  <div class="panel panel-pad">
    <h3 class="h5 mb-1"><?= e(t('evolution_ca')) ?></h3>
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
    <h3 class="h5"><?= e(t('alertes')) ?></h3>
    <?php if (!$alertes['stock'] && !$alertes['retard']): ?>
      <p class="alerte ok"><span class="ico" aria-hidden="true">✔</span><span><?= e(t('aucune_alerte')) ?></span></p>
    <?php endif; ?>

    <?php if ($alertes['stock']): ?>
      <div class="alerte" role="status">
        <span class="ico" aria-hidden="true">⚠</span>
        <div>
          <strong><?= e(t('alerte_stock_titre')) ?></strong> — <?= e(t('alerte_stock_texte', ['n' => $alertes['stock']])) ?>
          <ul class="list-unstyled small my-1">
            <?php foreach ($stockBas as $p): ?>
              <li><a href="<?= url('/produits/' . $p['id_produit']) ?>"><?= e($p['nom']) ?></a>
                — <?= format_m($p['quantite_stock']) ?> / <?= format_m($p['seuil_alerte']) ?></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?= url('/produits?stock_bas=1') ?>"><?= e(t('alerte_stock_lien')) ?> →</a>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($alertes['retard']): ?>
      <div class="alerte" role="status">
        <span class="ico" aria-hidden="true">⏰</span>
        <div>
          <strong><?= e(t('alerte_retard_titre')) ?></strong> — <?= e(t('alerte_retard_texte', ['n' => $alertes['retard'], 'j' => $joursRetard])) ?><br>
          <a href="<?= url('/commandes?retard=1') ?>"><?= e(t('alerte_retard_lien')) ?> →</a>
        </div>
      </div>
    <?php endif; ?>
    <hr>
    <h3 class="h6"><?= e(t('raccourcis')) ?></h3>
    <div class="d-grid gap-2">
      <a href="<?= url('/commandes?statut=brouillon') ?>" class="btn btn-outline-secondary"><?= e(t('brouillons_valider')) ?></a>
      <a href="<?= url('/commandes?statut=validee') ?>" class="btn btn-outline-secondary"><?= e(t('commandes_livrer')) ?></a>
      <a href="<?= url('/clients/nouveau') ?>" class="btn btn-outline-secondary"><?= e(t('ajouter_client')) ?></a>
    </div>
  </div>
</div>
