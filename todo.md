📘 PRD – Gestion de Bibliothèque Personnelle (Laravel)
1. Présentation du projet
1.1 Contexte

De nombreuses personnes possèdent une bibliothèque personnelle (livres papier ou numériques) mais n’ont aucun outil pour gérer efficacement leurs livres, suivre leurs lectures ou organiser leurs collections.

1.2 Objectif du projet

Développer une application web avec Laravel permettant à un utilisateur de :

Gérer ses livres personnels

Organiser sa bibliothèque

Suivre l’état de lecture

Rechercher et filtrer facilement ses livres

2. Public cible

Étudiants

Lecteurs passionnés

Utilisateurs souhaitant gérer leurs livres personnels

3. Acteurs du système
Acteur	Description
Utilisateur	Gère sa bibliothèque personnelle
Administrateur (optionnel)	Gère les catégories, statistiques globales

💡 Pour un projet scolaire, un seul rôle (Utilisateur) suffit largement.

4. Fonctionnalités principales
4.1 Authentification

Inscription

Connexion

Déconnexion

Réinitialisation du mot de passe

4.2 Gestion des livres (CRUD)

Chaque livre contient :

Titre

Auteur

Catégorie

Description

Date de publication

ISBN (optionnel)

Image de couverture (upload)

Statut de lecture

Fonctionnalités :

Ajouter un livre

Modifier un livre

Supprimer un livre

Consulter la liste des livres

Voir les détails d’un livre

4.3 Gestion des catégories

Ajouter / modifier / supprimer une catégorie

Associer un livre à une catégorie

Exemples :

Roman

Science

Informatique

Histoire

4.4 Gestion du statut de lecture

Chaque livre peut avoir un statut :

📕 Non lu

📘 En cours

📗 Lu

Fonctionnalités :

Changer le statut

Filtrer les livres par statut

4.5 Recherche et filtres

Recherche par titre ou auteur

Filtrage par :

Catégorie

Statut

Date d’ajout

4.6 Tableau de bord (Dashboard)

Nombre total de livres

Nombre de livres lus / en cours / non lus

Derniers livres ajoutés

5. Exigences fonctionnelles

Un utilisateur ne peut voir que ses propres livres

Les données doivent être sécurisées

Validation des formulaires

Messages de succès et d’erreur clairs

6. Exigences non fonctionnelles
6.1 Technologies

Backend : Laravel

Frontend : Blade + Bootstrap (ou Tailwind)

Base de données : MySQL

Authentification : Laravel Breeze / Jetstream

ORM : Eloquent

6.2 Sécurité

Protection CSRF

Hashage des mots de passe

Middleware auth

6.3 Performance

Pagination des livres

Requêtes optimisées avec Eloquent

7. Modèle de données (simplifié)
Tables principales :
users

id

name

email

password

books

id

user_id

category_id

title

author

description

publication_date

status

cover_image

categories

id

name

8. Interfaces attendues

Page de connexion / inscription

Dashboard utilisateur

Liste des livres

Formulaire ajout / modification de livre

Page détails d’un livre

Gestion des catégories

9. Évolutions possibles (bonus)

Export PDF / Excel

Statistiques graphiques

Lecture de livres numériques

Partage de bibliothèque

Mode sombre

10. Critères de réussite

Application fonctionnelle sans erreurs

CRUD complet

Relations bien utilisées (User → Books → Categories)

Code organisé (MVC)

Interface propre et responsive

💡 Conseil prof / examen

Si tu veux impressionner le prof :

Utilise des policies

Ajoute une migration propre

Utilise des Form Requests

Respecte les conventions Laravel