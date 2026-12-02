# Billetterie d'événements

Projet d'évaluation Symfony.

## Thème

Plateforme de réservation d'événements : concerts, conférences, spectacles, ateliers…
Les visiteurs consultent les événements à venir, les utilisateurs inscrits réservent des places,
et les administrateurs gèrent les catégories et les événements.

## Membres

- Paul Fery (projet réalisé seul)

## Installation

```bash
git clone URL
cd dossier_projet
composer install
```

Dupliquer le fichier `.env` en `.env.local`, puis y mettre les accès à la base de données (`DATABASE_URL`).

```bash
php bin/console d:d:c
php bin/console d:m:m
symfony server:start
```

Ouvrir ensuite `http://localhost:8000` : la page redirige automatiquement vers `/fr`.
