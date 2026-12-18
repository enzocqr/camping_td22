# Site vitrine d'un camping (en cours)

Site vitrine d'un camping du Périgord noir, développé en PHP avec une architecture MVC.
Projet réalisé en binôme dans le cadre du BUT Informatique (IUT de Laval).

## Pages

- **Accueil** : présentation du camping, des zones d'hébergement et des tarifs
- **Localisation** : accès et situation géographique
- D'autres pages sont en cours de développement (hébergements…)

## Stack technique

- PHP 8 (architecture MVC : contrôleurs, modèles, vues)
- HTML, CSS responsive
- JavaScript (menu de navigation mobile)

## Organisation du code

```
app/
├── controllers/   → un contrôleur par page
├── models/
└── views/         → vues et layout commun (header, footer)
public/            → point d'entrée (index.php), CSS, JS, images
```

## Lancer le projet

```bash
git clone https://github.com/enzocqr/camping_td22.git
cd camping_td22
php -S localhost:8000 -t public
```
