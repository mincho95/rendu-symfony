# Billetterie d'événements

Evaluation Symfony.

## Thème

Plateforme de réservation d'événements : concerts, conférences, spectacles, ateliers…
Les visiteurs consultent les événements à venir, les utilisateurs inscrits réservent des places,
et les administrateurs gèrent les catégories et les événements.

## Membre

- Paul FERY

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
