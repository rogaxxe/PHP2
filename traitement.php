<?php
echo "<pre>";
print_r($_POST);
echo "</pre>";
$nom = trim($_POST["nom"] ?? "");
$type = $_POST["type"] ?? "";
$memoireTexte = $_POST["memoire"] ?? "";
$actif = isset($_POST["actif"]);
$erreurs = [];
$typesAutorises = ["serveur", "poste", "reseau"];
if ($nom === "") {
    $erreurs[] = "Le nom est obligatoire.";
}
if (!in_array($type, $typesAutorises, true)) {
    $erreurs[] = "Le type est invalide.";
}
$memoire = filter_var($memoireTexte, FILTER_VALIDATE_INT);
if ($memoire === false || $memoire < 1 || $memoire > 1024) {
    $erreurs[] = "La mémoire doit être un entier entre 1 et 1024.";
}
if (count($erreurs) > 0) {
    echo "<ul>";
    foreach ($erreurs as $erreur) {
        echo "<li>" . htmlspecialchars($erreur) . "</li>";
    }
    echo "</ul>";
    return;
}
echo "Nom : " . htmlspecialchars($nom) . "<br>";
echo "Type : " . htmlspecialchars($type) . "<br>";
echo "Mémoire : " . $memoire . " Go<br>";
echo "Actif : " . ($actif ? "oui" : "non");
<label><input type="checkbox" name="services[]" value="web"> Web</label>
<label><input type="checkbox" name="services[]" value="bdd"> Base de données</label>
<label><input type="checkbox" name="services[]" value="cache"> Cache</label>