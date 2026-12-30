// Sans JavaScript, le formulaire s'affiche en entier et s'envoie normalement.
const form = document.querySelector('#formulaire-devis');
const etapes = [...form.querySelectorAll('fieldset')];
const titre = document.getElementById('titre');
const position = document.getElementById('position');
const barres = document.querySelector('.barres');
const aide = document.querySelector('aside');
const photos = document.getElementById('photos');
const TITRE_ONGLET = document.title;
let etape = 0;

// Les boutons radio partagent un nom ; les autres champs ont leur propre identifiant.
const cle = (c) => (c.type === 'radio' ? c.name : c.id);

function erreur(nom, message = '') {
  const p = document.getElementById('erreur-' + nom);
  p.textContent = message;
  p.hidden = !message;
  form
    .querySelectorAll(`#${nom}, [name="${nom}"]`)
    .forEach((c) => (message ? c.setAttribute('aria-invalid', 'true') : c.removeAttribute('aria-invalid')));
}

function messagePour(c) {
  if (c === photos) {
    const f = [...photos.files];
    if (f.length > 5) return `Vous avez choisi ${f.length} photos : gardez-en 5 au maximum.`;
    const lourde = f.find((x) => x.size > 8 * 1024 * 1024);
    if (lourde) return `La photo ${lourde.name} dépasse 8 Mo. Choisissez-en une plus légère.`;
    if (f.some((x) => !['image/jpeg', 'image/png', 'image/webp'].includes(x.type)))
      return 'Choisissez des photos au format JPG, PNG ou WebP.';
    return '';
  }
  const vide = c.required && c.type !== 'radio' && !c.value.trim();
  const tel = c.name === 'telephone' && !/^(0|\+?33|0033)[1-9]\d{8}$/.test(c.value.replace(/[\s.\-()]/g, ''));
  const mail = c.name === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(c.value.trim());
  return vide || tel || mail || !c.validity.valid ? (c.dataset.erreur ?? '') : '';
}

function valider(i) {
  let premier;
  const vus = new Set();
  etapes[i].querySelectorAll('input, textarea').forEach((c) => {
    const nom = cle(c);
    if (vus.has(nom) || !document.getElementById('erreur-' + nom)) return;
    vus.add(nom);
    const m = messagePour(c);
    erreur(nom, m);
    if (m) premier ??= c;
  });
  premier?.focus();
  return !premier;
}

function afficher(i, focus = true) {
  etape = i;
  etapes.forEach((e, n) => (e.hidden = n !== i));
  titre.textContent = etapes[i].dataset.titre;
  position.textContent = `Étape ${i + 1} sur ${etapes.length}`;
  document.title = `Étape ${i + 1} sur ${etapes.length} : ${TITRE_ONGLET}`;
  barres.querySelectorAll('i').forEach((b, n) => b.classList.toggle('fait', n <= i));
  if (focus) {
    titre.focus({ preventScroll: true });
    scrollTo(0, 0);
  }
}

form.noValidate = true;
form.classList.add('etapes');
barres.hidden = position.hidden = false;
form.querySelectorAll('[data-nav], [data-retour]').forEach((e) => (e.hidden = false));
form.querySelectorAll('legend').forEach((l) => l.classList.add('lecteur'));
const voulu = new URLSearchParams(location.search).get('travaux');
form.querySelectorAll('[name="travaux"]').forEach((r) => {
  if (r.value === voulu) r.checked = true;
});
afficher(0, false);

const suite = () => {
  if (valider(etape)) afficher(etape + 1);
};
form.querySelectorAll('[data-suite]').forEach((b) => b.addEventListener('click', suite));
form.querySelectorAll('[data-retour]').forEach((b) => b.addEventListener('click', () => afficher(etape - 1)));
form.addEventListener('input', (e) => {
  const nom = cle(e.target);
  if (document.getElementById('erreur-' + nom)) erreur(nom);
});

/** Affiche les erreurs trouvées par le serveur, à l'étape du premier champ concerné. */
function afficherErreurs(erreurs) {
  const champs = Object.keys(erreurs).filter((nom) => nom !== 'envoi');
  if (!champs.length) return false;
  const numero = etapes.findIndex((e) => champs.some((nom) => e.querySelector('#erreur-' + nom)));
  afficher(numero);
  champs.forEach((nom) => erreur(nom, erreurs[nom]));
  etapes[numero].querySelector('[aria-invalid="true"]')?.focus();
  return true;
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  if (etape < etapes.length - 1) return suite(); // touche Entrée avant la dernière étape
  if (!valider(etape)) return;
  const bouton = form.querySelector('[data-envoi]');
  if (bouton.disabled) return;
  const alerte = document.getElementById('erreur-envoi');
  alerte.hidden = true;
  bouton.disabled = true;
  bouton.textContent = 'Envoi en cours…';
  let messageServeur;
  try {
    const r = await fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { Accept: 'application/json' },
    });
    if (!r.ok) {
      const { erreurs = {} } = await r.json();
      if (afficherErreurs(erreurs)) return;
      messageServeur = erreurs.envoi;
      throw new Error('Demande refusée');
    }
    const d = new FormData(form);
    const choix = form.querySelector('[name="travaux"]:checked').closest('label').textContent.trim();
    const resume = {
      email: String(d.get('email')),
      commune: String(d.get('commune')),
      travaux: choix,
      photos: String(photos.files.length || 'Aucune'),
    };
    document.querySelectorAll('[data-r]').forEach((x) => (x.textContent = resume[x.dataset.r]));
    form.hidden = barres.hidden = aide.hidden = true;
    document.getElementById('merci').hidden = false;
    position.textContent = 'Demande envoyée';
    titre.textContent = 'Merci, nous avons votre demande';
    document.title = `Demande envoyée : ${TITRE_ONGLET}`;
    titre.focus({ preventScroll: true });
    scrollTo(0, 0);
  } catch {
    alerte.textContent =
      messageServeur ?? "La demande n'est pas partie. Vos réponses sont toujours là : réessayez, ou appelez-nous.";
    alerte.hidden = false;
  } finally {
    bouton.disabled = false;
    bouton.textContent = 'Envoyer la demande';
  }
});
