// Comparateur avant / après

document.querySelectorAll('.facade').forEach((f) => {
  const curseur = f.querySelector('input');
  curseur.addEventListener('input', () => {
    f.style.setProperty('--pos', curseur.value + '%');
    curseur.setAttribute('aria-valuetext', curseur.value + ' % avant travaux');
  });
});
