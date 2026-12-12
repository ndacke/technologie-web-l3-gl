<?php
class Etudiant
{
    const CLASSES = ["L3 LGL", "L3 LRT", "M1 MDS"];

    public static function tous()
    {
        return Database::connexion()->query("SELECT * FROM etudiant ORDER BY nomEtudiant, prenomEtudiant")->fetchAll();
    }

    public static function trouver($id)
    {
        $requete = Database::connexion()->prepare("SELECT * FROM etudiant WHERE idEtudiant = ?");
        $requete->execute([$id]);
        $etudiant = $requete->fetch();
        return $etudiant === false ? null : $etudiant;
    }

    public static function matriculeDejaPris($matricule, $id)
    {
        $requete = Database::connexion()->prepare("SELECT COUNT(*) FROM etudiant WHERE matricule = ? AND idEtudiant <> ?");
        $requete->execute([$matricule, $id]);
        return $requete->fetchColumn() > 0;
    }

    public static function ajouter($e)
    {
        $requete = Database::connexion()->prepare(
            "INSERT INTO etudiant (matricule, prenomEtudiant, nomEtudiant, emailEtudiant, classe) VALUES (?, ?, ?, ?, ?)"
        );
        $requete->execute([$e["matricule"], $e["prenomEtudiant"], $e["nomEtudiant"], $e["emailEtudiant"], $e["classe"]]);
    }

    public static function modifier($id, $e)
    {
        $requete = Database::connexion()->prepare(
            "UPDATE etudiant SET matricule = ?, prenomEtudiant = ?, nomEtudiant = ?, emailEtudiant = ?, classe = ? WHERE idEtudiant = ?"
        );
        $requete->execute([$e["matricule"], $e["prenomEtudiant"], $e["nomEtudiant"], $e["emailEtudiant"], $e["classe"], $id]);
    }

    public static function supprimer($id)
    {
        $requete = Database::connexion()->prepare("DELETE FROM etudiant WHERE idEtudiant = ?");
        $requete->execute([$id]);
    }
}
