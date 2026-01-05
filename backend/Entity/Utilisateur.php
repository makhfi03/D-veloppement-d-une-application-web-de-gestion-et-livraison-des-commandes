<?php
class Utilisateur
{
    private null $id;
    private string $nom;
    private string $email;
    private string $password;
    private string $role;
    private array $commandes;

    public function __construct($id, $nom, $email, $password, $role, $commandes)
    {
        $this->id = $id;
        $this->id = $nom;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->commandes = $commandes;
    }

    public function getId()
    {
        return $this->id;
    }
    public function getNOM()
    {
        return $this->nom;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getPassword()
    {
        return $this->password;
    }
    public function getRole()
    {
        return $this->role;
    }
    public function getCommandes()
    {
        return $this->commandes;
    }

    public function setId($id)
    {
        $this->id = $id;
    }
    public function setNom($nom)
    {
        $this->nom = $nom;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function setPassword($password)
    {
        $this->password = $password;
    }
    public function setRole($role)
    {
        $this->role = $role;
    }
    public function setCommandes($commandes)
    {
        $this->commandes = $commandes;
    }
}
