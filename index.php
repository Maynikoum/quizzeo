<?php
 declare(strict_types=1);
session_start();


$texte = "Bienvenue sur Quizzeo";
echo '<span style="font-size: 45px;">' . $texte . '</span>';

$user = "";
$emailuser = "";
$passworduser = "";


$client = [$user => "user", $emailuser => "emailuser", $passworduser => "$passworduser"];
