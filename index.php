<?php
//add your racinWEB
$racineWeb = '/www/v2/';

require './modele/Modele.php';

$billets = getBillets();

require './vue/vueAccueil.php';

require './vue/gabarit.php';
