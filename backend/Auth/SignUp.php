<?php
require "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $role     = $_POST['role'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($email) && !empty($role) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT id FROM utilisateur WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            echo "Username déjà utilisé.";
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO utilisateur (username, email, role, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $role, $hashedPassword]);
        echo "Inscription réussie. <a href='../../frontend/auth/login.html'>Se connecter</a>";
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}
