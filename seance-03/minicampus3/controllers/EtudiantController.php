<?php
class EtudiantController
{
    public function liste()
    {
        $etudiants = Etudiant::tous();

        $messages = [
            "ajoute" => "L’étudiant a été ajouté.",
            "modifie" => "L’étudiant a été modifié.",
            "supprime" => "L’étudiant a été supprimé.",
        ];
        $message = $messages[$_GET["message"] ?? ""] ?? null;

        $titre = "Les étudiants";
        require "views/entete.php";
        require "views/etudiants/liste.php";
        require "views/pied.php";
    }

    public function formulaire($id)
    {
        $etudiant = ["matricule" => "", "prenomEtudiant" => "", "nomEtudiant" => "", "emailEtudiant" => "", "classe" => ""];

        if ($id > 0) {
            $etudiant = Etudiant::trouver($id);
            if ($etudiant === null) {
                http_response_code(404);
                exit("Étudiant introuvable.");
            }
        }

        $erreurs = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            foreach (["matricule", "prenomEtudiant", "nomEtudiant", "emailEtudiant", "classe"] as $champ) {
                $etudiant[$champ] = trim($_POST[$champ] ?? "");
                if ($etudiant[$champ] === "") {
                    $erreurs[$champ] = "Ce champ est obligatoire.";
                }
            }
            if (!isset($erreurs["emailEtudiant"]) && !filter_var($etudiant["emailEtudiant"], FILTER_VALIDATE_EMAIL)) {
                $erreurs["emailEtudiant"] = "Adresse e-mail invalide.";
            }
            if (!isset($erreurs["classe"]) && !in_array($etudiant["classe"], Etudiant::CLASSES, true)) {
                $erreurs["classe"] = "Classe inconnue.";
            }
            if (!isset($erreurs["matricule"]) && Etudiant::matriculeDejaPris($etudiant["matricule"], $id)) {
                $erreurs["matricule"] = "Ce matricule existe déjà.";
            }

            if (count($erreurs) === 0) {
                if ($id === 0) {
                    Etudiant::ajouter($etudiant);
                    header("Location: index.php?message=ajoute");
                } else {
                    Etudiant::modifier($id, $etudiant);
                    header("Location: index.php?message=modifie");
                }
                exit;
            }
        }

        $titre = $id === 0 ? "Ajouter un étudiant" : "Modifier un étudiant";
        $adresse = $id === 0 ? "index.php?action=ajouter" : "index.php?action=modifier&id=" . $id;
        $classes = Etudiant::CLASSES;
        require "views/entete.php";
        require "views/etudiants/formulaire.php";
        require "views/pied.php";
    }

    public function supprimer()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Méthode non autorisée : utilisez le bouton Supprimer.");
        }

        Etudiant::supprimer((int) ($_POST["id"] ?? 0));

        header("Location: index.php?message=supprime");
        exit;
    }
}
