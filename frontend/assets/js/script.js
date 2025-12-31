// Système de notification simple
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.style.cssText = `
        position: fixed; bottom: 20px; right: 20px;
        padding: 1rem 2rem; background: white;
        box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        border-radius: 8px; border-left: 5px solid ${type === 'success' ? '#10b981' : '#ef4444'};
        z-index: 10000; transition: 0.5s;
    `;
    toast.innerText = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Simulation acceptation offre
function acceptOffer(orderId) {
    showToast("Offre acceptée ! Notification envoyée au livreur.");
    // Ici, vous changeriez l'état du DOM
}

// Fonction pour simuler le cycle de vie d'une commande
function updateOrderStatus(orderId, newStatus) {
    const statusMap = {
        'expediee': { text: 'Expédiée', class: 'status-progress' },
        'terminee': { text: 'Terminée', class: 'status-done' }
    };

    console.log(`Commande ${orderId} passée à l'état : ${newStatus}`);
    showToast(`Statut mis à jour : ${statusMap[newStatus].text}`);
}

// Gestion des onglets ou filtres
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelector('.filter-btn.active').classList.remove('active');
        btn.classList.add('active');
        // Logique de filtrage ici
    });
});

const orders = [
    { id: 1, title: "Colis A", isDeleted: false },
    { id: 2, title: "Colis B", isDeleted: false }
];

function softDeleteOrder(id) {
    const order = orders.find(o => o.id === id);
    if (order) {
        order.isDeleted = true; // La commande reste en mémoire mais ne sera plus affichée au client
        renderOrders(); // Rafraîchir l'affichage
        showToast("Commande supprimée avec succès", "danger");
    }
}

function renderOrders() {
    // Filtrer pour ne montrer que ce qui n'est pas "soft deleted"
    const visibleOrders = orders.filter(o => !o.isDeleted);
    // ... logique pour injecter dans le HTML
}