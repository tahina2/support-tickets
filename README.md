🎫 Support Ticket

Application web de gestion des demandes de support développée avec Laravel. Elle permet aux utilisateurs de créer et suivre leurs tickets, et aux agents de gérer les demandes, leur statut et leur priorité.

✨ Fonctionnalités

- Création et suivi des tickets de support
- Recherche de tickets par titre ou description
- Filtrage par statut, priorité et catégorie
- Gestion des catégories et des agents
- Tableau de bord de suivi
- Notifications
- Interface responsive

🛠️ Technologies utilisées

- Backend : Laravel, PHP
- Frontend : Blade, Tailwind CSS, Livewire Flux UI
- Icônes : Lucide

🚀 Installation

1. Clonez le dépôt :
   
   git clone <URL_DU_DEPOT>
cd <NOM_DU_PROJET>

2. Installez les dépendances PHP et JavaScript :
   
   composer install
npm install

3. Créez votre fichier d’environnement :
   
   cp .env.example .env
php artisan key:generate

4. Configurez les paramètres de la base de données dans le fichier ".env".

5. Exécutez les migrations :
   
   php artisan migrate

6. Lancez les ressources frontend et le serveur Laravel :
   
   npm run dev
php artisan serve

📌 À propos

Ce projet a pour objectif de simplifier le suivi des demandes d’assistance grâce à une interface claire et à des outils de recherche et de filtrage.

---

Développé avec Laravel.
