<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/frontend/assets/css/style.css">
</head>

<body>

    <?php include '../../backend/Auth/Login.php' ?>;

    <header>
        <nav>
            <a href="../../index.html" class="logo">QuickDelivery.</a>
            <div style="display: flex; align-items: center; gap: 20px;">
                <span class="badge" id="userRoleBadge" style="background: #f1f5f9;"><?= $user['role'] ?></span>
                <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
            </div>
        </nav>
    </header>

    <div class="container" style="max-width: 900px;">
        <div class="flex-between" style="margin-bottom: 20px;">
            <a href="/frontend/client/orders.php" class="btn" style="background: #e2e8f0;">← Retour à la liste</a>
            <span class="badge status-progress">En cours de livraison</span>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <div class="card">
                <h2 style="margin-bottom: 1rem;">Colis #ORD-8829</h2>
                <div style="margin-bottom: 2rem; padding: 1rem; background: var(--bg); border-radius: 8px;">
                    <p><strong>📍 Départ:</strong> 45 Avenue de la République, Paris</p>
                    <p style="margin-top: 10px;"><strong>🏁 Arrivée:</strong> 12 Rue du Port, Bordeaux</p>
                </div>

                <h4>Description du contenu</h4>
                <p style="color: var(--text-muted); margin-bottom: 20px;">
                    3 Cartons de matériel informatique fragile. Poids total estimé : 15kg.
                </p>

                <div class="timeline" style="border-left: 2px solid var(--brand); padding-left: 20px;">
                    <p>✅ <strong>10:30</strong> - Commande créée</p>
                    <p>✅ <strong>14:15</strong> - Offre acceptée (Livreur: Marc D.)</p>
                    <p style="color: var(--brand);">🔵 <strong>16:00</strong> - En transit vers destination</p>
                </div>
            </div>

            <div class="card" style="height: fit-content;">
                <h3>Actions</h3>
                <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">

                <button class="btn btn-primary" style="width: 100%; margin-bottom: 10px;" onclick="updateOrderStatus('expediee')">
                    Marquer comme Expédié
                </button>

                <button class="btn" style="width: 100%; background: var(--success); color: white;" onclick="updateOrderStatus('terminee')">
                    Valider la réception
                </button>
            </div>
        </div>
    </div>
</body>

</html>