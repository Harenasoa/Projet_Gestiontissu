<?php
// Page d'accueil publique : présentation de Tisstrack + connexion / inscription
$images = array_map(function ($f) { return url('/public/img/' . $f); },
    ['maille.jpg', 'tissu-bordeaux.jpg', 'rayures.jpg', 'lin.png', 'toile.jpg', 'grain.png']);
$etiquettes = ['Maille, 42 m', 'Lin rouge, 18 m', 'Rayures, 64 m', 'Lin lavé, 9 m', 'Toile, 120 m', 'Coton, 37 m'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tisstrack – gestion de stock pour boutiques de tissus</title>
  <meta name="description" content="Suivez vos rouleaux de tissu au mètre près, préparez les commandes de vos clients et soyez prévenu avant la rupture de stock.">
  <link rel="stylesheet" href="<?= url('/public/css/app.css') ?>">
  <link rel="stylesheet" href="<?= url('/public/css/scrapbook.css') ?>">
  <link rel="stylesheet" href="<?= url('/public/css/accueil.css') ?>">
</head>
<body class="home">
<a class="skip" href="#quoi">Aller au contenu</a>
<nav class="hnav in" style="--d:.05s" aria-label="Navigation principale">
  <a class="hlogo" href="<?= url('/') ?>">Tisstrack</a>
  <div class="hacts"><a class="ghost" href="<?= url('/connexion') ?>">Se connecter</a><a class="btn btn-primary" href="<?= url('/inscription') ?>">S'inscrire</a></div>
</nav>

<header class="hero">
  <div class="ttl">
    <h1 class="in" style="--d:.45s" aria-label="Chaque mètre compte">Chaque metre<br>compte</h1>
    <p class="hand note in" style="--d:1.4s">alerte avant<br>le dernier mètre</p>
  </div>
  <p class="label in" style="--d:.7s">Gestion de stock pour boutiques de tissus</p>
  <p class="sub in" style="--d:.85s">Suivez vos rouleaux au mètre près, préparez les commandes de vos clients et soyez prévenu avant la rupture de stock.</p>
  <div class="band in" id="band" style="--d:1s" data-imgs='<?= e(json_encode($images)) ?>' data-tags='<?= e(json_encode($etiquettes, JSON_UNESCAPED_UNICODE)) ?>' aria-label="Exemples de tissus en stock, faites glisser"></div>
  <div class="cta in" style="--d:1.2s">
    <a class="btn btn-primary" href="<?= url('/inscription') ?>">Créer mon compte</a>
    <a class="ghost" href="<?= url('/connexion') ?>">J'ai déjà un compte</a>
  </div>
  <p class="hand note2 in" style="--d:1.6s">gratuit pour commencer</p>
</header>

<section id="quoi" class="quoi">
  <h2>Ce que fait Tisstrack</h2>
  <div class="feats">
    <article class="scrap"><span class="tape"></span><img src="<?= url('/public/img/maille.jpg') ?>" alt=""><h3>Le stock en mètres</h3><p>Coton, lin, wax, soie : chaque tissu avec sa couleur, sa catégorie et son prix en Ariary.</p></article>
    <article class="scrap"><span class="tape"></span><img src="<?= url('/public/img/rayures.jpg') ?>" alt=""><h3>Les commandes</h3><p>Le total se calcule seul et le stock se met à jour à chaque commande validée.</p></article>
    <article class="scrap"><span class="tape"></span><img src="<?= url('/public/img/toile.jpg') ?>" alt=""><h3>Vos clients</h3><p>Coordonnées et historique des commandes de chaque client, au même endroit.</p></article>
  </div>
</section>

<footer class="hfoot">
  <div class="tex"></div>
  <h2>Pret a ranger le stock ?</h2>
  <p>Inscription en une minute, avec vérification de votre adresse e-mail.</p>
  <a class="btn btn-light" href="<?= url('/inscription') ?>">Créer mon compte</a>
  <p><a href="<?= url('/connexion') ?>">Se connecter</a></p>
</footer>
<script src="<?= url('/public/js/accueil.js') ?>"></script>
</body>
</html>
