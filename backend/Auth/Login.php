<?php
session_start();
require '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'client') {
                header("Location: ../../frontend/client/create-order.html");
            } elseif ($user['role'] === 'livreur') {
                header("Location: ../../frontend/livreur/my-offers.html");
            } else {
                header("Location: ../../frontend/index.html");
            }
            exit;

        } else {
            echo "Username ou mot de passe incorrect.";
        }

    } else {
        echo "Veuillez remplir tous les champs.";
    }
}
