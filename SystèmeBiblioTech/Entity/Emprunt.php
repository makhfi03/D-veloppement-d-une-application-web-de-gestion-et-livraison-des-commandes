<?php

class Emprunt{
    private int $id;
    private DateTime $dateReservation;

    public function __construct($id, $dateReservation)
    {
        $this->id = $id;
        $this->dateReservation = $dateReservation;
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

    public function getDateReservation()
    {
        return $this->dateReservation;
    }
 
    public function setDateReservation($dateReservation)
    {
        $this->dateReservation = $dateReservation;

        return $this;
    }
}