---
description: "Mode debug rapide pour Projet_PPE1 (erreur, bug, 500, session, SQL, route, PDO): prioriser cause probable, fichiers cibles, correction minimale compatible MVC, puis procedure de test courte"
applyTo: "**/*.php"
---

# Mode Debug Rapide - Five M2L

Quand la demande concerne un bug, une erreur, un comportement inattendu, une verification ou une correction:

## Ordre de reponse obligatoire
1. Cause probable en 1-3 phrases.
2. Fichiers exacts a verifier/modifier (controleur/modele/vue/routeur).
3. Correction minimale et compatible avec l'architecture existante.
4. Procedure de test reproductible (URL/action + resultat attendu).

## Checklist de diagnostic
- Verifier l'action routee dans `public/index.php?action=...`.
- Verifier la cle session utilisee (`id_joueur` prioritaire, compat legacy si necessaire).
- Verifier les preconditions metier (droits admin/capitaine, statut tournoi, quota 16, timing match +2h).
- Verifier les requetes PDO et la coherence des colonnes SQL.
- Verifier l'affichage avec `htmlspecialchars()` dans la vue.

## Regles de correction
- Toujours proposer la plus petite modif possible.
- Ne pas casser les signatures publiques existantes.
- Conserver le flux MVC: route -> controleur -> modele -> vue/layout.
- Si redirection: `header(...)` puis `exit;`.
- En cas de doute sur les sessions, harmoniser progressivement sans regression.

## Sortie attendue apres correction
- Liste courte des fichiers modifies.
- Risques de regression eventuels.
- Etapes de verification manuelle rapides.
