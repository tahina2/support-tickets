# 🎫 Support Tickets Tahina

Application web de gestion des demandes de support développée avec Laravel. Les clients peuvent créer et suivre leurs demandes, tandis que les agents et administrateurs les traitent depuis une interface commune.

## 📸 Captures d’écran

### Page d’accueil

La page publique présente le service et permet aux visiteurs de découvrir ses fonctionnalités avant de créer un compte ou de se connecter.

![Page d’accueil de Support Tickets Tahina](docs/images/accueil-public.png)

### Connexion

L’écran de connexion permet d’accéder à son espace avec son adresse e-mail et son mot de passe, ou de continuer avec Google.

![Écran de connexion](docs/images/connexion.png)

### Tableau de bord

Le tableau de bord présente une vue d’ensemble du support : nombre total de tickets, tickets ouverts, en cours de traitement et résolus.

![Tableau de bord Support Tickets Tahina](docs/images/dashboard.png)

### Liste des tickets et filtres

La liste permet de rechercher une demande et de combiner les filtres par statut, priorité et catégorie.

![Liste des tickets avec recherche et filtres](docs/images/tickets-filtres.png)

## ✨ Fonctionnalités

- Création, consultation et suivi des tickets de support
- Recherche dans le titre et la description d’un ticket
- Filtres combinables par statut, priorité et catégorie
- Affichage des tickets selon le rôle et les droits de l’utilisateur
- Mise à jour du statut, de la priorité et de l’assignation selon les permissions
- Commentaires et pièces jointes sur les tickets accessibles
- Notifications lors de la création d’un ticket, d’un changement de statut, d’une assignation ou d’un nouveau commentaire
- Tableau de bord avec les indicateurs globaux du support
- Gestion du profil et paramètres de sécurité du compte
- Connexion avec Google, vérification de l’adresse e-mail, authentification à deux facteurs et passkeys
- Interface responsive

## 👥 Utilisateurs et rôles

| Rôle | Accès et actions |
|---|---|
| **Client** | Crée des tickets et consulte uniquement ses propres demandes. Il peut modifier le contenu, la catégorie et la priorité de ses tickets, ajouter des commentaires et des pièces jointes. Il ne peut pas modifier le statut ou l’assignation, ni supprimer un ticket. |
| **Agent** | Consulte les tickets non assignés et ceux qui lui sont assignés. Il peut traiter les tickets accessibles, changer leur statut et priorité, commenter et ajouter des pièces jointes. Un agent ne peut s’assigner qu’à lui-même. |
| **Administrateur** | Consulte tous les tickets, peut les modifier, les assigner à un agent et les supprimer. Il peut également modifier leur statut, priorité et contenu. |

Les tickets suivent trois statuts : **Ouvert**, **En cours** et **Résolu**. Les niveaux de priorité sont **Basse**, **Moyenne** et **Haute**.

## 🔎 Recherche et filtres

Depuis la page **Tickets**, les critères peuvent être combinés pour affiner la liste :

- **Recherche** : correspondance dans le titre ou la description
- **Statut** : ouvert, en cours ou résolu
- **Priorité** : basse, moyenne ou haute
- **Catégorie** : par exemple Technique, Facturation, Compte ou Profil utilisateur

Le bouton **Réinitialiser** efface les critères et **Rechercher** applique la sélection. Les résultats sont paginés et les filtres sont conservés lors du changement de page.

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

Ce projet a pour objectif de simplifier le suivi des demandes d’assistance grâce à une interface claire et à des outils de recherche, de filtrage et de collaboration.
