🌾 Agriculture Connect

Agriculture Connect est une application web minimaliste développée avec PHP (Laravel) et MySQL, conçue pour faciliter les ventes et achats dans le secteur agricole 🌱🚜.
Elle permet aux utilisateurs de publier des statuts en tant que vendeur ou acheteur, de postuler aux annonces, de recevoir des notifications et de gérer leur profil en toute sécurité.

🚀 Fonctionnalités

🔐 Authentification sécurisée (Inscription, Connexion, Déconnexion)

📝 Partage de statuts : publier des offres ou des demandes (ex. vente de terrains, fruits, légumes, matériels agricoles, production animale ou végétale, services de travaux, etc.)

📩 Postulations aux statuts : possibilité de postuler sur un statut qui vous intéresse avec un message personnalisé

🔔 Notifications en temps réel (hachées en base de données) : lorsqu’un utilisateur postule à votre statut

👤 Gestion du profil : mise à jour des informations personnelles (nom, email, téléphone, etc.)

📱 Contact direct : possibilité de contacter les vendeurs/acheteurs via email ou téléphone

🎨 Interface moderne avec TailwindCSS + HTML Blade

🛠️ Stack Technique

Backend : Laravel
 (PHP 8+)

Base de données : MySQL (Eloquent ORM, Migrations, Seeders)

Frontend : Blade, HTML5, TailwindCSS

Authentification : Middleware Laravel, Hashage sécurisé des mots de passe

Notifications : Système de notifications Laravel (stockées en DB, récupérées via Blade)

Gestion des dépendances : Composer
 & NPM

⚙️ Installation et Configuration
1️⃣ Cloner le projet
git clone https://github.com/koussaygmati/agriculture-connect.git
cd agriculture-connect

2️⃣ Installer les dépendances
composer install
npm install && npm run dev

3️⃣ Configurer l’environnement

Copiez le fichier .env.example vers .env puis configurez :

APP_NAME="Agriculture Connect"
APP_ENV=local
APP_KEY=base64:xxxxxx
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agriculture_connect
DB_USERNAME=root
DB_PASSWORD=

4️⃣ Générer la clé d’application
php artisan key:generate

5️⃣ Lancer les migrations
php artisan migrate --seed

6️⃣ Démarrer le serveur
php artisan serve

📸 Aperçu des fonctionnalités

Dashboard (Home) : liste des statuts publiés

Créer un statut : vendre ou acheter un produit agricole

Postuler : envoyer une demande ou offre sur un statut

Notifications : voir qui a postulé à votre annonce

Profil utilisateur : modifier vos infos et coordonnées

🔮 Améliorations futures

📊 Système de messagerie instantanée entre vendeurs et acheteurs

🌍 Localisation des annonces avec carte interactive

📱 Application mobile (Flutter / React Native)

📦 Système de gestion de stock et de livraison

⭐ Notation et avis des vendeurs/acheteurs

👨‍💻 Auteur

Développé par Koussay
📧 Contact : koussaygmt@gmail.com

👉 Avec cette appli, l’agriculture devient plus connectée, plus simple et plus rapide ! 🌿