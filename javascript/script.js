document.addEventListener("DOMContentLoaded", () => {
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
      if (!response.ok) {
        throw new Error(`Erreur réseau (${response.status})`);
      }

      const data = await response.json();
      const rawListe = Array.isArray(data) ? data : data.top3;
      const joueurs = Array.isArray(rawListe) ? rawListe.slice(0, 3) : [];

      if (joueurs.length === 0) {
        top3List.innerHTML = "<p>Aucun score pour le moment.</p>";
        return;
      }

      top3List.innerHTML = joueurs
        .map((joueur, index) => {
          const pseudo = escapeHtml(String(joueur.pseudo ?? "Anonyme"));
          const score = escapeHtml(String(joueur.score ?? joueur.points ?? 0));
          const rang = index + 1;

          return `
            <div class="classement-ligne">
              <span><strong>#${rang}</strong> ${pseudo}</span>
              <span><strong>${score} pts</strong></span>
            </div>
          `;
        })
        .join("");
    } catch (erreur) {
      console.error("Impossible de charger le Top 3 :", erreur);
      if (!top3List.innerHTML.trim()) {
        top3List.innerHTML = "<p>Classement indisponible pour le moment.</p>";
      }
    }
  }

  // Lien actif dans la barre de navigation
  const pageCourante = window.location.pathname.split("/").pop() || "index.php";
  document.querySelectorAll("nav a").forEach((lien) => {
    const cible = (lien.getAttribute("href") || "").split("?")[0];
    if (cible === pageCourante) {
      lien.classList.add("is-active");
    }
  });

  // Surbrillance des cartes de quiz au survol
  document.querySelectorAll(".quiz-carte").forEach((carte) => {
    carte.addEventListener("mouseenter", () => carte.classList.add("is-highlighted"));
    carte.addEventListener("mouseleave", () => carte.classList.remove("is-highlighted"));
  });

  // Retour fluide en haut de page
  const btnHaut = document.querySelector("[data-scroll-top]");
  if (btnHaut) {
    btnHaut.addEventListener("click", (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  // Chargement immédiat puis toutes les 10 secondes
  rafraichirTop3();
  setInterval(rafraichirTop3, 10000);
});