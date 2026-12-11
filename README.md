# Détection de la rétinopathie diabétique au Cameroun

Application web d'aide au dépistage de la rétinopathie diabétique à partir de l'analyse d'images du fond d'œil. Projet académique réalisé en groupe dans le cadre de [nom du cours / diplôme] à [nom de l'établissement], année [année].

## Contexte

La rétinopathie diabétique est une complication du diabète pouvant entraîner la cécité si elle n'est pas détectée à temps. Au Cameroun, l'accès aux ophtalmologues reste limité dans certaines régions. Ce projet propose un outil d'aide au dépistage basé sur l'analyse automatique d'images du fond d'œil.

## Fonctionnalités

- Téléversement d'images de fond d'œil par le personnel soignant
- Analyse automatique de l'image via un service Python
- Affichage du résultat (patient atteint / non atteint)
- Historique des analyses

## Architecture

- **Backend web** : Laravel (PHP)
- **Service d'analyse d'image / IA** : Python (Flask)
- **Base de données** : MySQL
- **Communication** : API HTTP entre Laravel et le service Python (`PYTHON_API_URL`)

## Technologies

| Composant | Technologie |
|-----------|-------------|
| Backend web | Laravel |
| Analyse d'image | Python (Flask) |
| Base de données | MySQL |
| Frontend | Blade |

## Mon rôle dans le projet

[À compléter : par exemple "J'ai développé le backend Laravel, l'API de communication avec le service Python, et conçu la base de données."]

## Installation

### Prérequis

- PHP >= 8.1, Composer
- MySQL
- Python >= 3.9

### Backend Laravel

```bash
git clone https://github.com/eduadarele-alt/retinopathie-diabetique-cameroun.git
cd retinopathie-diabetique-cameroun

composer install
cp .env.example .env
php artisan key:generate
## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
