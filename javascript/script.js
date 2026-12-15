// Actualisation du Top 3 toutes les 10 secondes
const top3List = document.getElementById("top3-list");

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

async function rafraichirTop3() {
    if (!top3List) return;

    try {
        const response = await fetch("top3.php", { cache: "no-store" });
        if (!response.ok) throw new Error("Erreur réseau");

        const data = await response.json();
        const joueurs = Array.isArray(data.top3) ? data.top3.slice(0, 3) : [];

        if (joueurs.length === 0) {
            top3List.innerHTML = "<p>Aucun score pour le moment.</p>";
            return;
        }

        top3List.innerHTML = joueurs
            .map((joueur) => `
                <li>
                    <span>${escapeHtml(String(joueur.pseudo ?? "Anonyme"))}</span>
                    <strong>${Number(joueur.score) || 0} pts</strong>
                </li>
            `)
            .join("");
    } catch (error) {
        console.error("Erreur lors de l'actualisation du Top 3 :", error);
    }
}

if (top3List) {
    rafraichirTop3();
    setInterval(rafraichirTop3, 10000);
}