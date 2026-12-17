# FocusMap

Application web de suivi d'objectifs : chaque objectif a des étapes, une progression en pourcentage et, si on le souhaite, un lieu affiché sur une carte.

Projet académique, Laravel (PHP, architecture MVC), ESSECT.

## Fonctionnalités

- Inscription, connexion, déconnexion
- Objectifs : créer, modifier, supprimer, avec catégorie (sport, études, projet, santé, autre), échéance et visibilité publique ou privée
- Étapes : ajouter, cocher, supprimer ; la progression se recalcule automatiquement
- Carte (Leaflet / OpenStreetMap) : choisir le lieu d'un objectif en cliquant, voir tous ses objectifs sur la carte, colorés selon leur progression
- Badges attribués automatiquement (premier objectif terminé, 10 étapes terminées)
- Suggestions d'étapes par IA (facultatif, nécessite une clé OpenAI)

## Technologies

Laravel 8, MySQL, Blade, Bootstrap 5, Leaflet, Axios.

## Installation

```bash
composer install
copy .env.example .env        # sous Linux/macOS : cp .env.example .env
php artisan key:generate
```

Renseigner la base de données dans `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), puis :

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Ouvrir http://127.0.0.1:8000

Compte de démonstration : `admin@focusmap.com` / `password`

## Suggestions par IA (facultatif)

Ajouter dans `.env` :

```
OPENAI_API_KEY=votre_cle
OPENAI_MODEL=gpt-4o-mini
```

Sans clé, le bouton affiche un message d'explication et le reste de l'application fonctionne normalement. Ne jamais publier le fichier `.env` sur GitHub.

## Structure

| Dossier | Rôle |
|---|---|
| `app/Models` | Objectif, Etape, Badge, User |
| `app/Http/Controllers/GoalController.php` | Objectifs, étapes, badges |
| `app/Http/Controllers/MapController.php` | Carte et données GeoJSON |
| `app/Http/Controllers/AIController.php` | Suggestions d'étapes |
| `app/Policies/ObjectifPolicy.php` | Qui peut voir, modifier, supprimer un objectif |
| `resources/views` | Pages Blade (layouts, auth, goals, map) |
