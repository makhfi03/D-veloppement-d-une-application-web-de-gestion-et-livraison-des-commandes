<?php
class CommandeService{
    public function getAllCommandes()
    {
        $commandeRepo = new CommandeRepository();
        $commandeRepo->read();
    }

    public function getCommandeById($id)
    {
        $commandeReposi = new CommandeRepository();
        $commandeReposi->getCommandeParId( $id);
        if (!$commandeReposi) {
            throw new Exception("error");
        }
    }

    public function createCommande($description, $date_creation, $etat): void
    {
        $commande = new CommandeRepository();
        $commande->ajouterCommande($description, $date_creation, $etat);
        if (empty($description['description']) || empty($date_creation['date_creation']) || empty($etat['etat'])) {
            throw new Exception("Champs obligatoires manquants");
        }
    }

    public function updatecommande($id, $description, $etat, $date_creation): void
    {
        $commandeRe = new CommandeRepository();
        $commandeRe->modifierCommande($description, $date_creation, $etat);
        if ($id <= 0) {
            throw new Exception("ID invalide");
        }
           
        }
    
    public function deleteCommande($date_creation, $id): void
    {
        $commandeDelete = new CommandeRepository();
        $commandeDelete->supprimerCommande($id, $date_creation);
        if ($id <= 0) {
            throw new Exception("ID invalide");
        }

        if (!$this->$commandeDelete) {
            throw new Exception("Suppression impossible");
        }
    }
}