# ELG Peinture

Site d'ELG Peinture, entreprise de peinture en Charente-Maritime. PHP 8.1 ou plus récent, MySQL ou MariaDB, sans framework.

## Démarrer

1. Copier `config/config.exemple.php` sous le nom `config/config.php`, puis compléter la base de données et le `secret`.
2. Importer `base-de-donnees/schema.sql` dans phpMyAdmin, ou lancer `mysql -u root -p < base-de-donnees/schema.sql`.
   Chez un hébergeur, la base existe déjà : retirer les lignes `CREATE DATABASE` et `USE` avant l'import.
3. Lancer le site depuis la racine du projet :

```bash
php -d upload_max_filesize=8M -d post_max_size=42M -S localhost:8000 -t public public/index.php
```

Le site s'ouvre sur http://localhost:8000. Les étapes 1 et 2 ne servent qu'aux demandes de devis : les pages s'affichent sans elles.

Extensions PHP nécessaires : `pdo_mysql`, `mbstring`, `fileinfo`, et `openssl` pour les e-mails.

## Rangement

```text
elg-peinture/
├── config/              Réglages : base de données, e-mails, mise en ligne
├── public/              Seul dossier visible depuis Internet
│   ├── index.php        Reçoit toutes les adresses du site
│   └── assets/
│       ├── css/         base, mise-en-page, composants, et un fichier par page dans pages/
│       ├── js/          avant-apres, carrousel, devis, filtre-chantiers
│       ├── images/      Photos à mettre dans chantiers/
│       └── polices/
├── src/
│   ├── noyau/           Démarrage, fonctions, adresses des pages, connexion à la base
│   ├── controleurs/     Réception des devis, e-mails, référencement
│   ├── donnees/         Textes et informations, un fichier par chantier dans chantiers/
│   └── vues/
│       ├── gabarit.php  Structure commune à toutes les pages
│       ├── partiels/    En-tête, pied de page, logo
│       ├── composants/  Carrousel, avant/après, carte de chantier, champ de formulaire…
│       ├── pages/       Une page = un fichier
│       └── emails/      Textes des e-mails
├── base-de-donnees/     Création des tables
├── bibliotheques/       PHPMailer 7.5.3 (envoi des e-mails)
├── stockage/            Photos reçues et journaux, jamais publics
└── outils/              php outils/informations-manquantes.php
```

## Où modifier quoi

| Je veux changer | Fichier |
| --- | --- |
| Téléphone, adresse, assurance… | `src/donnees/entreprise.php` |
| Textes des prestations | `src/donnees/prestations.php` |
| Ajouter un chantier | Copier un fichier de `src/donnees/chantiers/` et mettre `exemple` à `false` |
| Couleurs et police | `public/assets/css/base.css` |
| En-tête et menu | `src/vues/partiels/entete.php` et `public/assets/css/mise-en-page.css` |
| Carrousel, avant/après | `src/vues/composants/` et `public/assets/css/composants.css` |
| Ajouter une page | Une entrée dans `src/noyau/routes.php` et un fichier dans `src/vues/pages/` |

## Demandes de devis

Chaque demande est enregistrée dans `demandes_devis`, ses photos dans `stockage/photos-devis/`, puis deux e-mails partent : un à l'entreprise, un au visiteur. Si l'e-mail échoue, la demande est gardée et l'erreur est notée dans `stockage/journaux/erreurs.log`.
Tant que `email.hote` est vide, les e-mails sont écrits dans `stockage/journaux/emails.log`.

## Mise en ligne

1. Choisir `public/` comme dossier du site chez l'hébergeur. Si c'est impossible, le `.htaccess` de la racine s'en charge.
2. Compléter `src/donnees/entreprise.php` et `config/config.php`, avec la vraie adresse du site en `https://`.
3. Mettre `en_ligne` à `true`. Google reste bloqué tant qu'une information obligatoire manque.
4. Envoyer une vraie demande de devis avec une photo, et vérifier la réception des deux e-mails.
