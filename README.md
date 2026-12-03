# 🎫 Support Ticket

Application web de gestion des demandes de support développée avec Laravel. Elle permet aux utilisateurs de créer et suivre leurs tickets, et aux agents de gérer les demandes, leur statut et leur priorité.

## ✨ Fonctionnalités

- Création et suivi des tickets de support
- Recherche de tickets par titre ou description
- Filtrage par statut, priorité et catégorie
- Gestion des catégories et des agents
- Tableau de bord de suivi
- Notifications
- Interface responsive

## 🛠️ Technologies utilisées

- Backend : Laravel, PHP
- Frontend : Blade, Tailwind CSS, Livewire Flux UI
- Icônes : Lucide

## 🚀 Installation

Clonez le dépôt et accédez au dossier du projet :

```bash
git clone https://github.com/tahina2/support-tickets.git
cd support-tickets
```

Installez les dépendances PHP et JavaScript :

```bash
composer install
npm install
```

Créez votre fichier d’environnement et générez la clé de l’application :

```bash
cp .env.example .env
php artisan key:generate
```

Configurez les paramètres de la base de données dans le fichier `.env`, puis exécutez les migrations :

```bash
php artisan migrate
```

Dans deux terminaux, lancez les ressources frontend et le serveur Laravel :

```bash
npm run dev
```

```bash
php artisan serve
```

## 📌 À propos

Ce projet a pour objectif de simplifier le suivi des demandes d’assistance grâce à une interface claire et à des outils de recherche et de filtrage.

Développé avec Laravel.
