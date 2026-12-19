# SAE-3.01__Developpement_application

## MoodAligner

Application web de suivi et d'alignement des humeurs/émotions par recommandation de contenu, pour l'équipe.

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
ps : si pas déjà connecté en tant qu'utilisateur PostgreSQL : sudo -iu postgres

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

ps : pour les prochaines utilisations, pensez à activer votre environnement virtuel avant d'exécuter le script Python : source venv/bin/activate

#### Étape 9 : Ingestion des contenus CSV
Le dossier ingestion contient les fichiers CSV, les fichiers audio et le script Python permettant d'alimenter les tables PostgreSQL.

Architecture :

    ingestion/
    ├── datasets/
    │   ├── contenus_textes.csv
    │   ├── contenus_images.csv
    │   └── contenus_audios.csv
    │
    ├── audio/
    │   └── fichiers MP3
    │
    └── scripts/
        └── ingest.py

##### Lancer le script d'ingestion
Depuis la racine du projet, avec l'environnement virtuel Python activé :
python ingestion/scripts/ingest.py

Le script permet notamment de :
- Importer les contenus textuels, images et audios
- Initialiser les catégories et les tags
- Alimenter les tables contenus et contenus_tags
- Associer automatiquement les tags selon les valeurs de valence et d'arousal

ps : les migrations Laravel doivent avoir été exécutées avant de lancer l'ingestion.

#### Étape 10 : Lancer l'application
Ouvrir deux autres terminaux.

    Terminal 2 (Serveur web Laravel) :
        php artisan serve

    Terminal 3 (Compilateur d'assets frontend) :
        npm run dev

Le premier terminal servira aux différentes commandes sur le système.

#### Étape 11 : Lancement final
Ouvrir un navigateur et lancer : http://127.0.0.1:8000
Si cela se lance correctement et que vous voyez l'interface Laravel, vous pouvez vous enregistrer (register).

---

### Conventions pour notre travail d'équipe

- **Branches** : `feature/nom-court`
- **Casse (Linux)** : Respecter strictement la casse attendue par Laravel (classes en PascalCase au début, vues en minuscules).
- **Commits** : Utiliser des messages courts et explicites.
- **Synchronisation** : Récupérer régulièrement les modifications de la branche develop.

---

### Fichier important du projet

Pour les icônes : https://lucide.dev/icons/

moodaligner/vite.config.js    /* ajoute des fichiers CSS et JS à l'intérieur */

    /* Partie Index de l'utilisateur */

moodaligner/app/Http/Controllers/IndexController    /* fichier avec les routes + initialisation de la route index */
moodaligner/resources/js/script_index.js    /* fichier Javascript (celui à modifier pour la page index) */
moodaligner/resources/css/style_index.js    /* fichier CSS (celui à modifier pour la page index) */
moodaligner/resources/views/index.blade.php    /* fichier HTML (celui à modifier pour la page index) */

    /* Partie Page About Us */

moodaligner/app/Http/Controllers/AboutController    /* fichier avec les routes + initialisation de la route about */
moodaligner/resources/js/script_about.js    /* fichier Javascript (celui à modifier pour la page about) */
moodaligner/resources/css/style_about.js    /* fichier CSS (celui à modifier pour la page about) */
moodaligner/resources/views/about_us.blade.php    /* fichier HTML (celui à modifier pour la page about us) */

    /* Autre Partie */

    - Connexion/Inscription/Dashboard
        ==> déjà initialisé par Laravel dans les mêmes répertoires que les pages about et index

---

### License Framework

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).