[Français](README.md)

# Theater Seat Selector for Reservations

A web platform for ticket reservation that allows viewing plays on display, the seating chart with available seats, and reserving a seat.

## Context

- **Course** : Initiation au développement côté serveur
- **Session** : Summer 2026
- **Establishment** : Collège Ahuntsic (AEC Web Programming)

**Team Work** : development of the complete seat selector version.

**Base provided by the teacher** : initial project architecture.

## Features

- Display of plays on poster with title, description and date
- Interactive seating plan with available and reserved seat indicators
- Seat reservation for a selected performance

## Technologies

- PHP (server-side)
- HTML / CSS (structure and styles)
- Bootstrap 5 (responsive design)
- JavaScript (interactivity)

## Running the Project

```bash
cd reservation-theatre-php
php -S localhost:8000 -t .
```

Open in browser: `http://localhost:8000/index.php`

## Structure

```
├── index.php        # Homepage and posters display
├── reserve.php      # Seat reservation page
├── config.php       # Main configuration
├── data/
│   ├── affiche.php  # Play display data
│   └── salle.php    # Room configuration and seats
├── test.php         # Test page
└── test.js          # JavaScript scripts
```

## Licence

MIT - See [LICENSE](LICENSE)