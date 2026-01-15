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
        <header class="flex-between" style="margin-bottom: 2rem;">
            <div>
                <h2>Mes Offres & Missions</h2>
                <p style="color: var(--text-muted);">Suivez vos propositions en temps réel</p>
            </div>
            <div class="card" style="padding: 0.5rem 1.5rem; margin: 0;">
                <span style="font-size: 0.8rem; color: var(--text-muted);">Gains ce mois</span>
                <p style="font-weight: 800; font-size: 1.2rem; color: var(--success);">1 240,00 €</p>
            </div>
        </header>

        <div class="card" style="padding: 0;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: var(--bg);">
                    <tr>
                        <th style="padding: 1rem; text-align: left;">Commande</th>
                        <th style="padding: 1rem; text-align: left;">Offre</th>
                        <th style="padding: 1rem; text-align: left;">Véhicule</th>
                        <th style="padding: 1rem; text-align: left;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 1rem;">📦 Écrans Gaming (Paris-Lille)</td>
                        <td style="padding: 1rem; font-weight: 600;">85 €</td>
                        <td style="padding: 1rem;">Fourgon</td>
                        <td style="padding: 1rem;"><span class="badge status-done">Acceptée</span></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 1rem;">✉️ Documents Notaire</td>
                        <td style="padding: 1rem; font-weight: 600;">20 €</td>
                        <td style="padding: 1rem;">Scooter</td>
                        <td style="padding: 1rem;"><span class="badge status-progress">En attente</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>