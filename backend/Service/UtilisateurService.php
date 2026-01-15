<?php 
include '../config/database.php';

class UtilisateurService{
    public function login(){
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'client') {
                header("Location: ../../frontend/client/orders.php");
            } elseif ($user['role'] === 'livreur') {
                header("Location: ../../frontend/livreur/my-offers.php");
            }
            exit;
        } else {
            echo "Username ou mot de passe incorrect.";
        }
    } else {
        echo "Veuillez remplir tous les champs.";
    }
    }
}