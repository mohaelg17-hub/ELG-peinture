// Filtre de la page Réalisations

const filtre = document.querySelector('.filtre');
if (filtre) {
  filtre.hidden = false;
  const boutons = filtre.querySelectorAll('button');
  const cartes = document.querySelectorAll('.grille > [data-type]');
  boutons.forEach((b) =>
    b.addEventListener('click', () => {
      boutons.forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
      let n = 0;
      cartes.forEach((c) => {
        c.hidden = !!b.dataset.type && c.dataset.type !== b.dataset.type;
        if (!c.hidden) n++;
      });
      document.getElementById('resultat').textContent = n > 1 ? `${n} chantiers affichés` : `${n} chantier affiché`;
    }),
  );
}
