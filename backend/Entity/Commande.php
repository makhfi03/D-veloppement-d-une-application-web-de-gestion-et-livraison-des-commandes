<?php

class Commande
{
    private int $id;
    private string $description;
    private string $etat;
    private DateTime $date_creation;

    public function __construct($id, $description, $etat, $date_creation)
    {
        $this->id = $id;
        $this->description = $description;
        $this->etat = $etat;
        $this->date_creation = $date_creation;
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

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getEtat(): string
    {
        return $this->etat;
    }

    public function setEtat(string $etat): self
    {
        $this->etat = $etat;

        return $this;
    }

    public function getDate(): DateTime
    {
        return $this->date_creation;
    }

    public function setDate(DateTime $date_creation): self
    {
        $this->date_creation = $date_creation;

        return $this;
    }
}
