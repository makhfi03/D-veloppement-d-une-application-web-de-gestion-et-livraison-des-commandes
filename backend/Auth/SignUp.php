<?php
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $role_id = $_POST['role_id'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($role_id) && !empty($email) && !empty($password)) {

        $stmt = $pdo->prepare("SELECT id FROM utilisateur WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            echo "Username déjà utilisé.";
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO utilisateur (username, role_id, email, password) VALUES (?, ?, ?, ?)");

        if ($stmt->execute([$username, $role_id, $email, $hashedPassword])) {
            echo "Inscription réussie. <a href='login.php'>Se connecter</a>";
        } else {
            echo "Erreur lors de l'inscription.";
        }
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}
