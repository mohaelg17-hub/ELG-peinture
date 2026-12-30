// Carrousel des chantiers

document.querySelectorAll('.carrousel').forEach((racine) => {
  const piste = racine.querySelector('.piste');
  const vues = [...piste.children];
  const commandes = racine.querySelector('.commandes');
  if (!commandes) return;
  const statut = commandes.querySelector('p');
  let actif = 0;
  racine.classList.add('pret');
  commandes.hidden = false;

  const marquer = (i) => {
    if (i === actif) return;
    actif = i;
    vues.forEach((v, n) => v.classList.toggle('actif', n === i));
    statut.textContent = `${i + 1} sur ${vues.length}`;
  };
  const aller = (i) => {
    const cible = (i + vues.length) % vues.length;
    const v = vues[cible];
    const doux = !matchMedia('(prefers-reduced-motion: reduce)').matches;
    piste.scrollTo({
      left: v.offsetLeft - (piste.clientWidth - v.offsetWidth) / 2,
      behavior: doux ? 'smooth' : 'instant',
    });
    visee = cible;
    marquer(cible);
  };
  // Suit le doigt ou le pavé tactile : la photo la plus proche du centre devient active.
  let visee = null;
  let fin = 0;
  piste.addEventListener(
    'scroll',
    () => {
      clearTimeout(fin);
      fin = window.setTimeout(() => (visee = null), 140);
      if (visee !== null) return;
      const milieu = piste.scrollLeft + piste.clientWidth / 2;
      const ecarts = vues.map((v) => Math.abs(v.offsetLeft + v.offsetWidth / 2 - milieu));
      marquer(ecarts.indexOf(Math.min(...ecarts)));
    },
    { passive: true },
  );

  commandes
    .querySelectorAll('button')
    .forEach((b) => b.addEventListener('click', () => aller(actif + Number(b.dataset.pas))));
  vues.forEach((v, i) =>
    v.addEventListener('click', () => {
      if (i !== actif) aller(i);
    }),
  );
  piste.addEventListener('keydown', (e) => {
    if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
    e.preventDefault();
    aller(actif + (e.key === 'ArrowRight' ? 1 : -1));
  });
});
