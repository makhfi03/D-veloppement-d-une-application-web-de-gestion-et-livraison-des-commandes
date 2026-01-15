<?php

class EmpruntRepository{
    function CreatEmprunt($dateReservation){
        global $pdo;
        $sql = 'INSERT INTO emprunt (dateReservation) VALUES (?)';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$dateReservation]);
    }

    function ReadEmprunt(){
        global $pdo;
        $sql = 'SELECT * FROM emprunt';
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll('FETCH_CLASS');
    }

    function UpdateEmprunt($id, $dateReservation){
        global $pdo;
        $sql = 'UPDATE emprunt SET dateReservation = ? WHERE id = ?';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id, $dateReservation]);
    }

    function DeleteEmprunt($id){
        global $pdo;
        $sql = 'DELETE emprunt WHERE id = ?';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}