<?php

class Bibliothecaire extends Utilisateur{
    private int $id;

    public function __construct($id, $username, $email, $password)
    {
        $this->id = $id;
        parent::__construct($id, $username, $email, $password);
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }
}