<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/frontend/assets/css/style.css">
</head>

<body>

    <nav>
        <a href="/frontend/index.html" class="logo">QuickDelivery.</a>
        <a href="orders.php" style="text-decoration: none; color: var(--text-main);">← Retour</a>
    </nav>

    <div class="container" style="max-width: 800px;">
        <div class="card">
            <h2 style="margin-bottom: 2rem; border-bottom: 2px solid var(--bg); padding-bottom: 1rem;">🚀 Nouvelle expédition</h2>
            <form>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label>Point de ramassage</label>
                        <input type="text" placeholder="Adresse de départ">
                    </div>
                    <div>
                        <label>Destination finale</label>
                        <input type="text" placeholder="Adresse d'arrivée">
                    </div>
                </div>

                <label>Détails du colis</label>
                <textarea style="width: 100%; padding: 0.8rem; border: 1px solid #e2e8f0; border-radius: 8px; height: 100px; margin-bottom: 1.2rem;" placeholder="Poids, dimensions, nature de la marchandise..."></textarea>

                <div style="display: flex; gap: 20px; margin-bottom: 1.5rem; background: var(--bg); padding: 1rem; border-radius: 8px;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" style="width: auto; margin: 0;"> Fragile
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" style="width: auto; margin: 0;"> Express (24h)
                    </label>
                </div>

                <div class="flex-between">
                    <p style="color: var(--text-muted);">Estimation : <strong style="color: var(--brand);">~ 35.00 €</strong></p>
                    <button type="submit" class="btn btn-primary">Publier la demande</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>