Présentation

Ce projet à été réalisé durant l'Hackathon SLAM édition 2026, le sujet m'ayant été délivrer fut restauration scolaire,
dans lequel plusieurs missions m'ont été confiée avec deux api de la mairie d'Angers en ressources.
L'usage de l'IA a été faite pendant la conception de ce projet.

lien vers le GitLab : https://gitlab.dombtsig.local/ebourget/hackathon-restauration

Hackathon Restauration — Guide d'installation (FR)

Ce document explique comment installer et lancer l'application localement.

PREREQUIS

- PHP 8.2+
- Composer
- Node.js (LTS recommandé) et npm
- Base de données (SQLite recommandé pour le développement local) ou MySQL/Postgres
- Extensions PHP recommandées : zip, gd, fileinfo, intl

INSTALLATION (locale)

1) Cloner le dépôt et entrer dans le répertoire :

    git clone <repo-url> hackathon-restauration
    cd hackathon-restauration

2) Installer les dépendances PHP :

    composer install

3) Installer les dépendances JS et builder les assets :

    npm install
    npm run build    # ou `npm run dev` pour le développement

4) Copier le fichier d'environnement et générer la clé d'application :

    copy .env.example .env    # Windows PowerShell
    php artisan key:generate

5) Configurer la base de données (option SQLite recommandé) :

    if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite }
    # Dans .env :
    # DB_CONNECTION=sqlite
    # DB_DATABASE=database/database.sqlite

Pour MySQL/Postgres, renseignez DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD dans .env.

6) Exécuter les migrations :

    php artisan migrate

7) Lancer le serveur local :

    php artisan serve
    # puis ouvrir http://127.0.0.1:8000

PDF DES MENUS

- La génération de PDF utilise barryvdh/laravel-dompdf.
- Route d'accès : GET /children/{child}/download-pdf (le parent propriétaire doit être connecté).
- Si le paquet ne s'installe pas correctement, activez les extensions PHP zip et gd et relancez composer install.

PARTAGE DES MENUS

- Il est possible de générer un lien de partage pour un enfant via le formulaire "Partager les menus" sur la page enfant.
- Le lien est valide pour la durée définie lors de la génération.

TESTS

    php artisan test
    # ou
    vendor/bin/phpunit

DEPANNAGE RAPIDE

- ext-... missing lors de composer require : activez l'extension correspondante dans php.ini.
- no such table : exécutez php artisan migrate.
- Erreurs d'installation composer liées à zip/unzip sur Windows : installez l'extension zip dans PHP et ajoutez unzip (ou Git Bash/7zip) au PATH.

REMARQUES

- Le projet contient un script PowerShell scripts/setup-dev.ps1 pour automatiser certaines étapes sur Windows.

VUE TECHNIQUE

Cette section décrit l'architecture et les principales technologies utilisées, ainsi que les raisons de ces choix.

- Framework back-end : Laravel (PHP 8.2+)
  - Raison : productivité élevée, routing clair, gestion des middlewares et sécurité intégrée. Laravel facilite la mise en place rapide d'API et de vues server-side.

- ORM : Eloquent
  - Raison : mapping simple entre modèles et base de données, relations expressives (hasMany, belongsTo, etc.) et intégration native aux migrations.

- Service layer
  - Exemple : App\Services\AngersApiService encapsule les appels à l'API externe (récupération des menus). Raison : séparer la logique d'accès externe du contrôleur pour faciliter les tests et la maintenance.

- Front-end : Tailwind CSS + Vite
  - Raison : développement d'interfaces rapides, classes utilitaires pour styles cohérents, et bundling moderne via Vite pour des temps de build et rechargement rapides.

- Génération PDF : barryvdh/laravel-dompdf
  - Raison : conversion HTML → PDF simple à intégrer avec une vue Blade dédiée (resources/views/children/menu-pdf.blade.php). Bon pour des exports imprimables/partageables.

- Stockage local léger : SQLite (pour développement)
  - Raison : configuration minimale, idéal pour prototypage et tests locaux. En production, préférer MySQL/Postgres selon besoins.

- Tests : PHPUnit / Laravel Testbench
  - Raison : test unitaire et fonctionnel pour controllers, services et modèles.

- Organisation du code
  - Contrôleurs : app/Http/Controllers (logique de requêtes et réponses)
  - Modèles : app/Models (reprennent la structure DB et les relations)
  - Services : app/Services (intégrations externes et logique métier réutilisable)
  - Vues : resources/views (Blade pour rendu HTML et génération PDF)

Pourquoi ces choix ?

- Rapidité de développement : Laravel + Eloquent permettent de monter rapidement des fonctionnalités (auth, migrations, relations).
- Séparation des responsabilités : services pour les appels externes, modèles pour la logique DB, vues pour l'affichage.
- Simplicité pour l'utilisateur final : Tailwind donne une UI propre sans beaucoup d'efforts CSS.
- Export/partage : DomPDF permet d'exporter précisément la même vue structurée que l'utilisateur voit.
