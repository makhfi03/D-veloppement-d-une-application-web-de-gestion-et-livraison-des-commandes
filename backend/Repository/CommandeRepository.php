<?php

include '../config/database.php';
include '../Entity/Commande.php';
include '../Entity/Client.php';

class CommandeRepository
{
    //Fonction d'ajout
    function ajouterCommande($description, $date_creation, $etat)
    {
        global $pdo;

        try {
            $sql = "INSERT INTO commande (description, date_creation, etat) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$description, $date_creation, $etat]);
        } catch (Exception) {
            echo "error";
        }
    }

    //Fonction d'affichage
    function read()
    {
        global $pdo;

        $sql = "SELECT*FROM commande";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Fonction de récupération par ID
    function getCommandeParId($id)
    {
        global $pdo;

        $sql = "SELECT * FROM commande WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Fonction de modification
    function modifierCommande($description, $etat, $date_creation)
    {
        global $pdo;

        $sql = "UPDATE commande SET description = ?, date_creation = ?, etat = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$description, $etat, $date_creation]);
    }

    //Fonction de suppression
    function supprimerCommande($id, $date_creation)
    {
        global $pdo;

        try {
            $sql = "DELETE FROM commande WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id, $date_creation]);
            return "succès";
        } catch (Exception) {
            echo "échec";
        }
    }
}
