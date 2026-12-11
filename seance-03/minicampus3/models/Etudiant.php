<?php
class Etudiant
{
    const CLASSES = ["L3 LGL", "L3 LRT", "M1 MDS"];

    public static function tous()
    {
        return Database::connexion()->query("SELECT * FROM etudiants ORDER BY nom, prenom")->fetchAll();
    }

    public static function trouver($id)
    {
        $requete = Database::connexion()->prepare("SELECT * FROM etudiants WHERE id = ?");
        $requete->execute([$id]);
        $etudiant = $requete->fetch();
        return $etudiant === false ? null : $etudiant;
    }

    public static function matriculeDejaPris($matricule, $id)
    {
        $requete = Database::connexion()->prepare("SELECT COUNT(*) FROM etudiants WHERE matricule = ? AND id <> ?");
        $requete->execute([$matricule, $id]);
        return $requete->fetchColumn() > 0;
    }

    public static function ajouter($e)
    {
        $requete = Database::connexion()->prepare(
            "INSERT INTO etudiants (matricule, prenom, nom, email, classe) VALUES (?, ?, ?, ?, ?)"
        );
        $requete->execute([$e["matricule"], $e["prenom"], $e["nom"], $e["email"], $e["classe"]]);
    }

    public static function modifier($id, $e)
    {
        $requete = Database::connexion()->prepare(
            "UPDATE etudiants SET matricule = ?, prenom = ?, nom = ?, email = ?, classe = ? WHERE id = ?"
        );
        $requete->execute([$e["matricule"], $e["prenom"], $e["nom"], $e["email"], $e["classe"], $id]);
    }

    public static function supprimer($id)
    {
        $requete = Database::connexion()->prepare("DELETE FROM etudiants WHERE id = ?");
        $requete->execute([$id]);
    }
}
