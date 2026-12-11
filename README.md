[English](README.en.md)

# Sélecteur de places pour réservation de théâtre

Une plateforme web de réservation permettant de visualiser les pièces à l'affiche, le plan de salle avec les places disponibles et de réserver une place.

## Contexte

- **Cours** : Initiation au développement côté serveur
- **Session** : Été 2026
- **Établissement** : Collège Ahuntsic (AEC Programmation web)

**Travail d'équipe** : développement de la version complète du sélecteur de places.

**Base fournie par le prof** : architecture initiale du projet.

## Fonctionnalités

- Affichage des pièces à l'affiche avec titre, description et date
- Plan de salle interactif avec repérage des places libres et réservées
- Réservation d'une place pour une représentation choisie

## Technologies

- PHP (serveur)
- HTML / CSS (structure et styles)
- Bootstrap 5 (design responsive)
- JavaScript (interactivité)

## Lancer le projet

```bash
cd reservation-theatre-php
php -S localhost:8000 -t .
```

Ouvrir dans un navigateur : `http://localhost:8000/index.php`

## Structure

```
├── index.php        # Page d'accueil et affiches
├── reserve.php      # Page de réservation de places
├── config.php       # Configuration principale
├── data/
│   ├── affiche.php  # Données des pièces à l'affiche
│   └── salle.php    # Configuration de la salle et places
├── test.php         # Page de test
└── test.js          # Scripts JavaScript
```

## Licence

MIT - Voir [LICENSE](LICENSE)