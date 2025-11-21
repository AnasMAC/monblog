<?php

use function PHPSTORM_META\expectedArguments;

function getBillets()
{
    try {
        $bdd = getBdd();
        $billets = $bdd->query('select BIL_ID as id, BIL_DATE as date,'
            . ' BIL_TITRE as titre, BIL_CONTENU as contenu from T_BILLET'
            . ' order by BIL_ID desc');
        return $billets;
    } catch (PDOException $e) {
        echo "Erreur de connexion : " . $e->getMessage();
        return exit(500);
    }
}

function getBdd()
{
    try {
        $bdd = new PDO('mysql:host=localhost;dbname=monblog;charset=utf8', 'root', '');
        return $bdd;
    } catch (PDOException $e) {
        echo "Erreur de connexion : " . $e->getMessage();
        return exit(500);
    }
}
