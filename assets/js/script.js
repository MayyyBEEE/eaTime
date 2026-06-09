document.addEventListener("DOMContentLoaded", () => {

    const Connexion = document.getElementById("Connexion");
    const Creation = document.getElementById("Creation");
    const creerCompte = document.getElementById("creerCompte");
    const retourConnexion = document.getElementById("retourConnexion");

    if (!Connexion || !Creation) return;

    creerCompte?.addEventListener("click", (e) => {
        e.preventDefault();
        Connexion.style.display = "none";
        Creation.style.display = "block";
    });

    retourConnexion?.addEventListener("click", (e) => {
        e.preventDefault();
        Creation.style.display = "none";
        Connexion.style.display = "block";
    });
});
