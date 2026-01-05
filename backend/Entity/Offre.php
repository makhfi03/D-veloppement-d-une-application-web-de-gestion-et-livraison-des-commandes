<?php

class Offre
{
    private int $id;
    private string $duree_estimee;
    private float $prix;
    private string $commande;
    private string $livreur_id;
    private string $vehicule;

    public function __construct($id, $duree_estimee, $prix, $commande, $livreur_id, $vehicule)
    {
        $this->id = $id;
        $this->duree_estimee = $duree_estimee;
        $this->prix = $prix;
        $this->commande = $commande;
        $this->livreur_id = $livreur_id;
        $this->vehicule = $vehicule;
    }


    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getvehicule(): string
    {
        return $this->vehicule;
    }

    public function setVehicule(string $vehicule): self
    {
        $this->vehicule = $vehicule;

        return $this;
    }

    public function getDureeEstimee(): string
    {
        return $this->duree_estimee;
    }

    public function setDureeEstimee(string $duree_estimee): self
    {
        $this->duree_estimee = $duree_estimee;

        return $this;
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

    public function setPrix(float $prix): self
    {
        $this->prix = $prix;

        return $this;
    }

    public function getCommande(): string
    {
        return $this->commande;
    }

    public function setCommande(string $commande): self
    {
        $this->commande = $commande;

        return $this;
    }

    public function getLivreur_id(): string
    {
        return $this->livreur_id;
    }

    public function setLivreur_id(string $livreur_id): self
    {
        $this->livreur_id = $livreur_id;

        return $this;
    }
}
