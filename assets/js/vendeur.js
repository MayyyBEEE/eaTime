// PARTIE ACCUEIL TOGGLE
// Ne pas changer ceci d'emplacement !

document.addEventListener('DOMContentLoaded', () => {
    const radios = document.querySelectorAll('input[name="temps"]');
    const content = document.getElementById('blocsTemps');

    const stats = window.statsData;

    radios.forEach(radio => {
        radio.addEventListener('change', () => {
            if (radio.value === 'jour') {
                // Ici : valeurs du jour
                content.innerHTML = `
                    <div class="blocy">
                        <div class="nbr">${stats[0]} €</div>
                        <div class="label">de chiffres d'affaires</div>
                    </div>
                    <div class="blocy">
                        <div class="nbr">${stats[1]}</div>
                        <div class="label">Commandes</div>
                    </div>
                `;
            } else {
                content.innerHTML = `
                    <div class="blocy">
                        <div class="nbr">${stats[2]} €</div>
                        <div class="label">de chiffres d'affaires</div>
                    </div>
                    <div class="blocy">
                        <div class="nbr">${stats[3]}</div>
                        <div class="label">Commandes</div>
                    </div>
                `;
            }
        });
    });
});
