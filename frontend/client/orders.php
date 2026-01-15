<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/frontend/assets/css/style.css">
</head>

<body>

    <header>
        <nav>
            <a href="../../index.html" class="logo">QuickDelivery.</a>
            <div style="display: flex; align-items: center; gap: 20px;">
                <span class="badge" id="userRoleBadge" style="background: #f1f5f9;">Client</span>
                <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
            </div>
        </nav>
    </header>

    <div class="container">
        <div class="flex-between" style="margin-bottom: 2rem;">
            <h2>Mes Commandes</h2>
            <a href="create-order.php" class="btn btn-primary">+ Nouvelle Commande</a>
        </div>

        <div class="card">
            <div class="flex-between">
                <div>
                    <span class="badge status-progress">En cours de traitement</span>
                    <h3 style="margin: 0.5rem 0;">Livraison Matériel Bureau</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Destination: 12 Rue des Lilas, Paris</p>
                </div>
                <div style="text-align: right;">
                    <p style="font-weight: 700; color: var(--brand);">45.00 €</p>
                    <button class="btn" style="background: #fee2e2; color: #b91c1c; font-size: 0.8rem; padding: 5px 10px;">Annuler</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>