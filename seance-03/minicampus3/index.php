<?php
require "config/Database.php";
require "models/Etudiant.php";
require "controllers/EtudiantController.php";

$controleur = new EtudiantController();
$action = $_GET["action"] ?? "liste";

if ($action === "liste") {
    $controleur->liste();
} elseif ($action === "ajouter") {
    $controleur->formulaire(0);
} elseif ($action === "modifier") {
    $controleur->formulaire((int) ($_GET["id"] ?? 0));
} elseif ($action === "supprimer") {
    $controleur->supprimer();
} else {
    http_response_code(404);
    echo "Page introuvable.";
}
