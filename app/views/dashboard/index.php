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
<header class="ph">
  <div>
    <h2 class="stitch"><?= titre_cousu(t('bonjour', ['nom' => $_SESSION['user']['nom']])) ?></h2>
    <p class="lead"><?= e(est_gestionnaire() ? t('vue_boutique') : t('vue_vendeur')) ?> <?= e(t('calcules_le', ['date' => $genereLe])) ?></p>
  </div>
  <div class="ph-act"><a href="<?= url('/commandes/nouvelle') ?>" class="btn"><?= e(ltrim(t('nouvelle_commande'), '+ ')) ?></a></div>
</header>

<form method="get" action="<?= url('/dashboard') ?>" class="panel filt<?= $periode === 'perso' ? ' grid4' : '' ?>">
  <label class="f" for="periode"><?= e(t('periode')) ?>
    <select id="periode" name="periode" data-auto-submit>
      <?php foreach ($periodes as $cle => $libelle): ?>
        <option value="<?= $cle ?>" <?= $periode === $cle ? 'selected' : '' ?>><?= e($libelle) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <?php if ($periode === 'perso'): ?>
    <label class="f" for="du"><?= e(t('periode_du')) ?><input type="date" id="du" name="du" value="<?= e($du) ?>"></label>
    <label class="f" for="au"><?= e(t('periode_au')) ?><input type="date" id="au" name="au" value="<?= e($au) ?>"></label>
    <div class="acts end"><button class="b2"><?= e(t('periode_appliquer')) ?></button></div>
  <?php endif; ?>
</form>

<div class="kpis">
  <a class="kpi" href="<?= e($lien($fJour)) ?>">
    <span class="kl"><?= e(t('kpi_jour')) ?></span>
    <b><?= (int)$jour['nb'] ?></b>
    <span class="kd"><?= e(t('kpi_jour_sub', ['date' => date('d/m/Y'), 'montant' => format_ar($jour['montant'])])) ?></span>
    <span class="more"><?= e(ucfirst(t('voir_liste'))) ?></span>
  </a>
  <a class="kpi" href="<?= e($lien($fCa)) ?>">
    <span class="kl"><?= e(t('kpi_ca')) ?></span>
    <b><?= format_ar($ca['montant']) ?></b>
    <span class="kd"><?= e(t('kpi_ca_sub', ['du' => format_date($du, false), 'au' => format_date($au, false), 'n' => (int)$ca['nb']])) ?></span>
    <span class="more"><?= e(ucfirst(t('voir_liste'))) ?></span>
  </a>
  <a class="kpi" href="<?= e($lien($fAttente)) ?>">
    <span class="kl"><?= e(t('kpi_attente')) ?></span>
    <b><?= (int)$attente['nb'] ?></b>
    <span class="kd"><?= e(t('kpi_attente_sub', ['montant' => format_ar($attente['montant'])])) ?></span>
    <span class="more"><?= e(ucfirst(t('voir_liste'))) ?></span>
  </a>
</div>

<div class="dash">
  <div class="panel">
    <h3><?= e(t('evolution_ca')) ?></h3>
    <p class="lead sm"><?= e(t($serie['parMois'] ? 'evolution_sub_mois' : 'evolution_sub_jour')) ?></p>
    <svg class="chart" font-family="DM Mono" font-size="11" fill="#5F5558" viewBox="0 0 <?= $L ?> <?= $H ?>" role="img" aria-label="<?= e(t('evolution_ca')) ?> (<?= format_date($du, false) ?> – <?= format_date($au, false) ?>)">
      <?php foreach ($graduations as $r): $y = $echelle($max * $r); ?>
        <line x1="<?= $g ?>" x2="<?= $L - 10 ?>" y1="<?= $y ?>" y2="<?= $y ?>" stroke="#E8DFDA" stroke-width="1"/>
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
                fill="<?= $couleur ?>" fill-opacity="<?= $opacite ?>" rx="2" class="b" style="animation-delay: <?= round($i * 0.02, 2) ?>s"/>
        </g>
        <?php if (($i % $pas === 0 && ($n - 1 - $i) >= ceil($pas / 2)) || $i === $n - 1): ?>
          <text x="<?= round($x + $larg / 2, 1) ?>" y="<?= $H - 8 ?>" text-anchor="middle"><?= e($p['libelle']) ?></text>
        <?php endif; ?>
      <?php endforeach; ?>
    </svg>
  </div>

  <div class="panel">
    <h3><?= e(t('alertes')) ?></h3>
    <ul class="alerts">
      <?php if (!$alertes['stock'] && !$alertes['retard']): ?>
        <li class="ok-line"><span class="pill-ok">✔ ok</span><span><?= e(t('aucune_alerte')) ?></span></li>
      <?php endif; ?>
      <?php foreach ($stockBas as $p): ?>
        <li><span class="pill-w">⚠ stock bas</span><a href="<?= url('/produits/' . $p['id_produit']) ?>"><?= e($p['nom']) ?></a>
          <span class="kd"><?= format_m($p['quantite_stock']) ?>, seuil <?= format_m($p['seuil_alerte']) ?></span></li>
      <?php endforeach; ?>
      <?php if ($alertes['retard']): ?>
        <li><span class="pill-w late">⏰ en retard</span><a href="<?= url('/commandes?retard=1') ?>"><?= e(t('alerte_retard_titre')) ?></a>
          <span class="kd"><?= e(t('alerte_retard_texte', ['n' => $alertes['retard'], 'j' => $joursRetard])) ?></span></li>
      <?php endif; ?>
    </ul>
    <?php if ($alertes['stock']): ?>
      <a class="ghost" href="<?= url('/produits?stock_bas=1') ?>"><?= e(t('alerte_stock_lien')) ?></a>
    <?php endif; ?>
    <?php if ($alertes['retard']): ?>
      <p style="margin-top:8px"><a class="ghost" href="<?= url('/commandes?retard=1') ?>"><?= e(t('alerte_retard_lien')) ?></a></p>
    <?php endif; ?>
    <h3 class="mt"><?= e(t('raccourcis')) ?></h3>
    <div class="sc">
      <a href="<?= url('/commandes?statut=brouillon') ?>" class="b2"><?= e(t('brouillons_valider')) ?></a>
      <a href="<?= url('/commandes?statut=validee') ?>" class="b2"><?= e(t('commandes_livrer')) ?></a>
      <a href="<?= url('/clients/nouveau') ?>" class="b2"><?= e(ltrim(t('ajouter_client'), '+ ')) ?></a>
    </div>
  </div>
</div>
