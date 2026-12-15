<?php
 declare(strict_types=1);
session_start();


$texte = "Bienvenue sur MALINI RASAKARAN";
echo '<span style="font-size: 100px;">' . $texte . '</span>';

$user = "";
$emailuser = "";
$passworduser = "";


$client = [$user => "user", $emailuser => "emailuser", $passworduser => "$passworduser"];

echo $user;
echo $emailuser;
echo $passworduser;
