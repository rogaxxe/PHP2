<?php

$nom = trim($_POST["nom"]);
$erreurs = [];

echo "Nom : " . $nom;

if ($nom === "") {
    $erreurs[] = "Nom obligatoire";
}

foreach ($erreurs as $erreur) {
    echo $erreur . "<br>";
}
