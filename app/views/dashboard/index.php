<?php
$lien = function ($f) { return lien_liste('/commandes', $f); };
$points = $serie['points'];
$maxRaw = max(array_column($points, 'ca'));
$max = $maxRaw > 0 ? $maxRaw : 1;
$n = count($points);
// Graphique en barres SVG : une barre par jour (ou par mois), hauteur = chiffre d'affaires
$L = 760; $H = 240; $g = 62; $b = 28; $h = 12;
$larg = ($L - $g - 10) / max(1, $n);
$barW = min(48, max(2, $larg * 0.7));
$pas = max(1, (int)ceil($n / 12));        // n'affiche qu'une étiquette sur « pas »
$echelle = function ($v) use ($max, $H, $b, $h) { return $H - $b - ($v / $max) * ($H - $b - $h); };
$abrege = function ($v) {
    if ($v >= 1000000) return rtrim(rtrim(number_format($v / 1000000, 1, ',', ''), '0'), ',') . ' M';
    if ($v >= 1000) {
        $dec = $v < 10000 ? 1 : 0;
        return rtrim(rtrim(number_format($v / 1000, $dec, ',', ''), '0'), ',') . ' k';
    }
    return (string)round($v);
};
$cleAujourdhui = date($serie['parMois'] ? 'Y-m' : 'Y-m-d');
$graduations = $maxRaw > 0 ? [0, 0.5, 1] : [0, 1];
?>
<div class="top">
  <div>
    <h2><?= e(t('bonjour', ['nom' => $_SESSION['user']['nom']])) ?></h2>
    <p class="muted mb-0"><?= e(est_gestionnaire() ? t('vue_boutique') : t('vue_vendeur')) ?> <?= e(t('calcules_le', ['date' => $genereLe])) ?></p>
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
    <div><label class="form-label" for="du"><?= e(t('periode_du')) ?></label><input type="date" id="du" name="du" value="<?= e($du) ?>" class="form-control"></div>
    <div><label class="form-label" for="au"><?= e(t('periode_au')) ?></label><input type="date" id="au" name="au" value="<?= e($au) ?>" class="form-control"></div>
    <button class="btn btn-outline-secondary"><?= e(t('periode_appliquer')) ?></button>
  <?php endif; ?>
</form>

<div class="kpis">
  <a class="kpi" href="<?= e($lien($fJour)) ?>">
    <div class="lab"><?= e(t('kpi_jour')) ?></div>
    <div class="val"><?= (int)$jour['nb'] ?></div>
    <div class="sub"><?= e(t('kpi_jour_sub', ['date' => date('d/m/Y'), 'montant' => format_ar($jour['montant'])])) ?> → <?= e(t('voir_liste')) ?></div>
  </a>
  <a class="kpi" href="<?= e($lien($fCa)) ?>">
    <div class="lab"><?= e(t('kpi_ca')) ?></div>
    <div class="val"><?= format_ar($ca['montant']) ?></div>
    <div class="sub"><?= e(t('kpi_ca_sub', ['du' => format_date($du, false), 'au' => format_date($au, false), 'n' => (int)$ca['nb']])) ?> → <?= e(t('voir_liste')) ?></div>
  </a>
  <a class="kpi" href="<?= e($lien($fAttente)) ?>">
    <div class="lab"><?= e(t('kpi_attente')) ?></div>
    <div class="val"><?= (int)$attente['nb'] ?></div>
    <div class="sub"><?= e(t('kpi_attente_sub', ['montant' => format_ar($attente['montant'])])) ?> → <?= e(t('voir_liste')) ?></div>
  </a>
</div>

<div class="cols">
  <div class="panel panel-pad">
    <h3 class="h5 mb-1"><?= e(t('evolution_ca')) ?></h3>
    <p class="muted small"><?= e(t($serie['parMois'] ? 'evolution_sub_mois' : 'evolution_sub_jour')) ?></p>
    <svg class="chart" viewBox="0 0 <?= $L ?> <?= $H ?>" role="img" aria-label="<?= e(t('evolution_ca')) ?> (<?= format_date($du, false) ?> – <?= format_date($au, false) ?>)">
      <?php foreach ($graduations as $r): $y = $echelle($max * $r); ?>
        <line x1="<?= $g ?>" x2="<?= $L - 10 ?>" y1="<?= $y ?>" y2="<?= $y ?>" stroke="#d9dde6" stroke-width="1"/>
        <?php if ($maxRaw > 0 || $r === 0): ?>
          <text x="<?= $g - 6 ?>" y="<?= $y + 4 ?>" text-anchor="end"><?= e($maxRaw > 0 ? $abrege($max * $r) : '0') ?></text>
        <?php endif; ?>
      <?php endforeach; ?>
      <?php foreach ($points as $i => $p):
        $x = $g + $i * $larg;
        $estAuj = $p['cle'] === $cleAujourdhui;
        $hBarre = $p['ca'] > 0 ? max(2, ($H - $b - $echelle($p['ca']))) : 2;
        $y = ($H - $b) - $hBarre;
        $barX = $x + ($larg - $barW) / 2;
        $couleur = $estAuj ? '#C99A45' : '#7A1424';   // bordeaux de la maquette, aujourd'hui en ocre
        $opacite = $p['ca'] > 0 ? '1' : ($estAuj ? '0.9' : '0.25'); ?>
        <g>
          <title><?= e($p['libelle']) ?> : <?= e(format_ar($p['ca'])) ?></title>
          <rect x="<?= round($x, 1) ?>" y="<?= $h ?>" width="<?= round($larg, 1) ?>" height="<?= $H - $b - $h ?>" fill="transparent"/>
          <rect x="<?= round($barX, 1) ?>" y="<?= round($y, 1) ?>" width="<?= round($barW, 1) ?>" height="<?= round($hBarre, 1) ?>"
                fill="<?= $couleur ?>" fill-opacity="<?= $opacite ?>" rx="2"/>
        </g>
        <?php if (($i % $pas === 0 && ($n - 1 - $i) >= ceil($pas / 2)) || $i === $n - 1): ?>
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
