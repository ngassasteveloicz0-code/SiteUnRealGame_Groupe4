// Validation côté navigateur du formulaire d'inscription.
// Elle améliore le confort de saisie, mais la vraie validation reste faite
// côté serveur, dans pages/traitement_inscription.php.
document.addEventListener('DOMContentLoaded', () => {
    const formulaire = document.getElementById('form-inscription');
    if (!formulaire) {
        return;
    }

    const jeux = formulaire.querySelectorAll('input[name="jeux[]"]');

    // HTML ne sait pas exiger "au moins une case cochée" : on le fait ici.
    const verifierJeux = () => {
        const auMoinsUn = Array.from(jeux).some((c) => c.checked);
        jeux.forEach((c) => c.setCustomValidity(''));
        if (jeux.length > 0 && !auMoinsUn) {
            jeux[0].setCustomValidity('Cochez au moins un jeu de rôle.');
        }
    };

    jeux.forEach((c) => c.addEventListener('change', verifierJeux));
    verifierJeux();

    formulaire.addEventListener('submit', (evenement) => {
        verifierJeux();
        if (!formulaire.checkValidity()) {
            evenement.preventDefault();
            formulaire.reportValidity();
        }
    });
});
