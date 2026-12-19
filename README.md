# SAE-3.01__Developpement_application

## MoodAligner

Application web de suivi et d'alignement des humeurs/émotions par recommandation de contenu, visant les professionnels de santé.

---

### Prérequis
- PHP 8.2+
- Composer
- Node.js & npm
- PostgreSQL
- Python 3.10+
- pip (gestionnaire de paquets Python)
- Git

#### Pour les utilisateurs Windows
Les commandes utilisées dans ce projet sont principalement des commandes Linux. Il est donc recommandé d'utiliser :
- WSL2 avec Debian ou Ubuntu (recommandé)
- Ou Docker, avec un environnement Linux configuré

Avec WSL2, vous pouvez installer Debian ou Ubuntu depuis le Microsoft Store, puis utiliser le terminal Linux pour exécuter les commandes du projet.

---

### Guide Étapes d’installation

#### Étape 1 : Cloner le dépôt GitHub
    git clone https://github.com/Denis-SAE-301-Developpement-application/SAE-3.01__Developpement_application.git
    cd SAE-3.01__Developpement_application

#### Étape 2 : Se mettre sur la bonne branche (à chaque fois)
    git checkout develop

#### Étape 3 : Installer les dépendances (PHP et JavaScript)

##### Pour le backend (PHP/Laravel)
    composer install

##### Pour le frontend (Node.js/Vite)
    npm install

#### Étape 4 : Configuration de votre fichier .env

##### Copier le fichier .env.example et le renommer .env (OBLIGATOIRE)
    cp .env.example .env

##### Ouvrir le fichier .env et modifier les paramètres PostgreSQL
    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=moodaligner
    DB_USERNAME=postgres
    DB_PASSWORD=votre_mot_de_passe_ou_vide

#### Étape 5 : Génération de la clé de l'application
    php artisan key:generate

#### Étape 6 : Créer la base de données dans PostgreSQL
    createdb -U postgres moodaligner
* PS : si pas déjà connecté en tant qu'utilisateur PostgreSQL : **sudo -iu postgres**

#### Étape 7 : Faire les migrations
    php artisan migrate

#### Étape 8 : Installation des dépendances Python
Python est utilisé pour le script d'ingestion des contenus CSV vers PostgreSQL.

##### Créer un environnement virtuel
    python3 -m venv venv

##### Activer l'environnement virtuel
    source venv/bin/activate

##### Installer les dépendances nécessaires
    pip install pandas sqlalchemy "psycopg[binary]" python-dotenv

* PS : pour les prochaines utilisations, pensez à activer votre environnement virtuel avant d'exécuter le script Python : source venv/bin/activate

#### Étape 9 : Ingestion des contenus CSV
Le dossier ingestion contient les fichiers CSV, les fichiers audio et le script Python permettant d'alimenter les tables PostgreSQL.

Architecture :

    ingestion/
        datasets/
            contenus_textes.csv
            contenus_images.csv
            contenus_audios.csv
        scripts/
            ingest.py

pour les fichier audio ceux si sont dans public/ingestion/audio

##### Lancer le script d'ingestion
Depuis la racine du projet, avec l'environnement virtuel Python activé :\

    python ingestion/scripts/ingest.py

Le script permet notamment de :
- Importer les contenus textuels, images et audios
- Initialiser les catégories et les tags
- Alimenter les tables contenus et contenus_tags
- Associer automatiquement les tags selon les valeurs de valence et d'arousal

PS : les migrations Laravel doivent avoir été exécutées avant de lancer l'ingestion.

#### Étape 10 : Lancer l'application
Ouvrir deux autres terminaux.

    Terminal 2 (Serveur web Laravel) :
        php artisan serve

    Terminal 3 (Compilateur d'assets frontend) :
        npm run dev

Le premier terminal servira aux différentes commandes sur le système.

#### Étape 11 : Lancement final
Ouvrir un navigateur et lancer : http://127.0.0.1:8000/
Si cela se lance correctement et que vous voyez l'interface Laravel, vous pouvez vous enregistrer (register).

---

### Conventions pour notre travail d'équipe

- **Branches** : `feature/nom-court`
- **Casse (Linux)** : Respecter strictement la casse attendue par Laravel (classes en PascalCase au début, vues en minuscules).
- **Commits** : Utiliser des messages courts et explicites.
- **Synchronisation** : Récupérer régulièrement les modifications de la branche develop.

---
### Fichier important du projet
#### 1. Structure principale commune à toutes les pages
- moodaligner/resources/css/css_structure/style_begin.css : contient la structure CSS commune à chaque page.
- moodaligner/resources/js/js_structure/script_begin.js : contient la structure JavaScript commune à chaque page.
- moodaligner/resources/views/html_structure/begin.blade.php : contient la structure HTML avec le header commun à chaque page.
- moodaligner/resources/views/html_structure/end.blade.php : contient la structure HTML avec le footer commun à chaque page.
#### 2. Partie Index de l'utilisateur
- moodaligner/app/Http/Controllers/IndexController : fichier avec les routes et l'initialisation de la route index.
- moodaligner/resources/js/script_index.js : fichier JavaScript (celui à modifier pour la page index).
- moodaligner/resources/css/style_index.css : fichier CSS (celui à modifier pour la page index).
- moodaligner/resources/views/index.blade.php : fichier HTML (celui à modifier pour la page index).
#### 3. Partie Page About Us
- moodaligner/app/Http/Controllers/AboutController : fichier avec les routes et l'initialisation de la route about.
- moodaligner/resources/js/script_about.js : fichier JavaScript (celui à modifier pour la page about).
- moodaligner/resources/css/style_about.css : fichier CSS (celui à modifier pour la page about).
- moodaligner/resources/views/about_us.blade.php : fichier HTML (celui à modifier pour la page about us).
#### 4. Partie Page For Us
- moodaligner/app/Http/Controllers/For_usController.php : fichier avec les routes et l'initialisation de la route for_us.
- moodaligner/resources/js/script_for_us.js : fichier JavaScript (celui à modifier pour la page for_us).
- moodaligner/resources/css/style_for_us.css : fichier CSS (celui à modifier pour la page for_us).
- moodaligner/resources/views/for_us.blade.php : fichier HTML (celui à modifier pour la page for_us).
#### 5. Partie Page Form Question
- moodaligner/app/Http/Controllers/Form_QuestionController.php : fichier avec les routes et l'initialisation de la route form_question.
- moodaligner/resources/js/script_form_question.js : fichier JavaScript (celui à modifier pour la page form_question).
- moodaligner/resources/css/style_form_question.css : fichier CSS (celui à modifier pour la page form_question).
- moodaligner/resources/views/form_question.blade.php : fichier HTML (celui à modifier pour la page form_question).
#### 6. Partie Page User Page
- moodaligner/app/Http/Controllers/UserPageController.php : fichier avec les routes et l'initialisation de la route user_page.
- moodaligner/resources/js/script_user_page.js : fichier JavaScript (celui à modifier pour la page user_page).
- moodaligner/resources/css/style_user_page.css : fichier CSS (celui à modifier pour la page user_page).
- moodaligner/resources/views/user_page.blade.php : fichier HTML (celui à modifier pour la page user_page).
#### 7. Autres parties importantes
- Connexion / Inscription / Dashboard : déjà initialisés par Laravel dans les mêmes répertoires que les pages About Us et Index.
- moodaligner/app/Models/Contenu.php : contient la définition du modèle correspondant à la table utilisée pour les contenus.
- moodaligner/routes/web.php : contient toutes les routes, c'est-à-dire les URL (/la_route_de_la_page) et leurs modalités d'authentification.
- moodaligner/vite.config.js : permet d'ajouter les fichiers CSS et JS nécessaires pour les liens entre les pages.

---

### License Framework

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
