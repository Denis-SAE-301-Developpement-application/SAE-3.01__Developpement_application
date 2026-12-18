# MoodAligner

**SAÉ 3.01 — Développement d’une application web**

MoodAligner vise à aider les utilisateurs à suivre l’évolution de leur humeur et à découvrir des contenus adaptés à leur état émotionnel.

**Que peut-on tester sur la branche `develop` ?** Le parcours décrit ici permet de créer un compte, d’accéder au tableau de bord et de modifier son profil. Le suivi de l’humeur et les recommandations ne sont pas encore accessibles depuis cette branche.

[Première installation](#première-installation) · [Lancement](#lancement) · [Parcours de test](#parcours-de-test) · [Structure du projet](#structure-du-projet)

## Première installation

Ces étapes sont à réaliser une seule fois. Si le projet est déjà installé, passez directement au [lancement](#lancement).

### 1. Vérifier les prérequis

| Outil | Rôle |
| --- | --- |
| Git | Récupérer le code du projet |
| PHP 8.3 ou version 8.x ultérieure, avec l’extension `pdo_pgsql` | Exécuter Laravel et communiquer avec PostgreSQL |
| Composer | Installer les dépendances PHP |
| Node.js et npm | Installer les dépendances de l’interface et lancer Vite |
| PostgreSQL et sa commande `createdb` | Créer et héberger la base de données locale |

Assurez-vous que le serveur PostgreSQL est démarré.

### 2. Récupérer le projet

Dans un terminal, clonez directement la branche `develop`.

```bash
git clone --branch develop https://github.com/Denis-SAE-301-Developpement-application/SAE-3.01__Developpement_application.git
cd SAE-3.01__Developpement_application
```

Exécutez toutes les commandes suivantes dans ce dossier, à la racine du projet. Vous y trouverez le fichier `artisan`.

### 3. Installer les dépendances

```bash
composer install
npm install
```

### 4. Configurer Laravel et PostgreSQL

À la racine du projet, faites une copie de `.env.example` et nommez-la `.env`. Ouvrez cette copie dans un éditeur de texte.

Videz la valeur de `APP_KEY` et remplacez les lignes de configuration de la base par les valeurs ci-dessous. **Retirez les signes `#` en début de ligne** pour que Laravel prenne en compte les paramètres.

```dotenv
APP_KEY=

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=moodaligner
DB_USERNAME=postgres
DB_PASSWORD="votre_mot_de_passe"
```

Remplacez `votre_mot_de_passe` par le mot de passe du compte PostgreSQL `postgres`. Si ce compte fonctionne sans mot de passe, laissez `DB_PASSWORD=`. Enregistrez le fichier et gardez-le privé.

### 5. Initialiser l’application et la base de données

```bash
php artisan key:generate
createdb -h 127.0.0.1 -U postgres moodaligner
php artisan migrate
```

La première commande génère la clé de Laravel. La deuxième crée la base `moodaligner` et peut demander le mot de passe PostgreSQL. La dernière crée les tables nécessaires à l’application.

Si vous avez déjà créé la base `moodaligner` pour ce projet, ignorez la commande `createdb`.

## Lancement

Ouvrez **deux terminaux à la racine du projet** et laissez-les ouverts pendant toute la démonstration.

**Terminal 1 — Serveur web Laravel**

```bash
php artisan serve
```

**Terminal 2 — Vite, pour les styles et les scripts de l’interface**

```bash
npm run dev
```

Ouvrez **[http://127.0.0.1:8000](http://127.0.0.1:8000)** dans votre navigateur. Si Laravel indique un autre port dans le premier terminal, utilisez l’adresse qu’il affiche.

Pour arrêter l’application, appuyez sur `Ctrl+C` dans chaque terminal.

## Parcours de test

La page d’accueil standard de Laravel est attendue sur cette branche.

| Étape | Action | Résultat attendu |
| --- | --- | --- |
| 1 | Ouvrir la [page d’inscription](http://127.0.0.1:8000/register) et créer un compte de test. | Le tableau de bord s’affiche. |
| 2 | Ouvrir le profil depuis le menu du compte, modifier le nom et enregistrer. | Le nouveau nom apparaît dans le profil après actualisation. |
| 3 | Se déconnecter, puis [se reconnecter](http://127.0.0.1:8000/login) avec le même compte. | Le tableau de bord est de nouveau accessible et le profil conserve le nom modifié. |

## En cas de difficulté

| Problème | Vérification |
| --- | --- |
| PostgreSQL refuse la connexion | Vérifiez que le service est démarré et que les paramètres `DB_*` du fichier `.env` sont actifs et corrects. Après modification, exécutez `php artisan config:clear`. |
| PHP affiche `could not find driver` | Vérifiez que l’extension `pdo_pgsql` est activée pour la version de PHP utilisée dans le terminal. |
| Une table est introuvable | Vérifiez le nom de la base dans `.env`, puis exécutez `php artisan migrate`. |
| La page apparaît sans styles ou affiche une erreur Vite | Vérifiez que `npm run dev` fonctionne toujours dans le deuxième terminal. |

## Structure du projet

| Fichier ou dossier | Contenu |
| --- | --- |
| `routes/web.php` | Adresses de l’accueil, du tableau de bord et du profil |
| `routes/auth.php` | Routes d’inscription, de connexion et de déconnexion |
| `app/Http/Controllers/` | Traitement des demandes liées au profil et à l’authentification |
| `resources/views/` | Pages de l’interface au format Blade, dont `welcome.blade.php` et `dashboard.blade.php` |
| `resources/css/app.css` et `resources/js/app.js` | Points d’entrée des styles et des scripts |
| `vite.config.js` | Configuration de Vite |
| `database/migrations/` | Définition et évolution des tables PostgreSQL |

## Conventions de l’équipe

- Créer une branche par fonctionnalité en suivant le modèle `feature/nom-court`.
- Nommer les classes en PascalCase et les vues en minuscules. Respecter la casse des chemins pour garantir leur fonctionnement sous Linux.
- Utiliser la bibliothèque [Lucide](https://lucide.dev/icons/) pour les icônes.

## Licence de Laravel

Le framework Laravel est distribué sous [licence MIT](https://opensource.org/licenses/MIT).
