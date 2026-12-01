# Modèle Logique de Données (MLD) — Portfolio PHP

## 1. Tableau récapitulatif des tables

| Table | Clé Primaire (PK) | Attributs | Clés Étrangères (FK) & Relations |
| :--- | :--- | :--- | :--- |
| **PROFIL** | `id_profil` | `nom_complet`, `titre_poste`, `bio`, `photo_url`, `email_contact` | — |
| **NAVIGATION_LIEN** | `id_lien` | `texte`, `url_ancre`, `ordre` | `id_profil` → `PROFIL(id_profil)` |
| **RESEAU_ICONE** | `id_icone` | `image_src`, `alt_text`, `lien_url` | `id_profil` → `PROFIL(id_profil)` |
| **INFO_CARTE** | `id_info` | `titre`, `sous_titre` | `id_profil` → `PROFIL(id_profil)` |
| **COMPETENCE** | `id_competence` | `nom`, `image_src`, `alt_text`, `est_special` | `id_profil` → `PROFIL(id_profil)` |
| **PROJET** | `id_projet` | `titre`, `description`, `statut`, `lien_github`, `lien_demo`, `date_creation` | `id_profil` → `PROFIL(id_profil)` |
| **TECHNOLOGIE** | `id_tech` | `nom_tech` | — |
| **PROJET_TECH** | `(id_projet, id_tech)` | — | `id_projet` → `PROJET(id_projet)`, `id_tech` → `TECHNOLOGIE(id_tech)` |

## 2. Représentation textuelle du MLD

* **PROFIL** (`#id_profil`, nom_complet, titre_poste, bio, photo_url, email_contact)
* **NAVIGATION_LIEN** (`#id_lien`, texte, url_ancre, ordre, *#id_profil*)
* **RESEAU_ICONE** (`#id_icone`, image_src, alt_text, lien_url, *#id_profil*)
* **INFO_CARTE** (`#id_info`, titre, sous_titre, *#id_profil*)
* **COMPETENCE** (`#id_competence`, nom, image_src, alt_text, est_special, *#id_profil*)
* **PROJET** (`#id_projet`, titre, description, statut, lien_github, lien_demo, date_creation, *#id_profil*)
* **TECHNOLOGIE** (`#id_tech`, nom_tech)
* **PROJET_TECH** (*#id_projet*, *#id_tech*)

## 3. Règles de gestion et cardinalités

* Un **PROFIL** possède plusieurs liens de navigation, icônes de réseaux, cartes d'information, compétences et projets (`1,N`).
* Un **PROJET** peut utiliser plusieurs **TECHNOLOGIE**s et une **TECHNOLOGIE** peut être utilisée dans plusieurs **PROJET**s (`N,M`), d'où la table d'association **PROJET_TECH**.
