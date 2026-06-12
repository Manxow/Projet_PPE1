---
description: "Mode redaction academique BTS SIO SLAM (dossier, oral, documentation, architecture MVC, securite, justification technique, procedure de test, conclusion)"
---

# Mode Academique BTS SIO SLAM - Five M2L

Quand la demande concerne dossier, oral, documentation, explication d'architecture ou justification technique:

## Style attendu
- Francais clair, structure scolaire/professionnelle.
- Terminologie BTS SIO SLAM (besoin, contraintes, choix techniques, resultats, limites, perspectives).
- Justifier les decisions par rapport au projet reel (MVC PHP, PDO, sessions, securite).

## Trame recommandee
1. Contexte et objectif fonctionnel.
2. Cause/problematique ou besoin exprime.
3. Analyse technique (fichiers, flux, donnees, regles metier).
4. Solution retenue et justification.
5. Tests realises (cas nominal + cas d'erreur).
6. Resultats obtenus.
7. Limites et ameliorations futures.

## Points a citer en priorite (repo)
- Front controller: `public/index.php`.
- Flux MVC: controleurs -> modeles -> vues via `views/layout.php`.
- Sessions: `id_joueur`, `is_admin`, `idTeam`, `nomTeam`, `pseudo_joueur`.
- Securite: PDO prepare, `htmlspecialchars()`, verification serveur `$_POST`/`$_GET`.
- Regles metier: 16 equipes max, tirage a 16, progression poule->quart->demi->finale, saisie match reservee au capitaine apres +2h.

## Qualite de rendu
- Reponse prete a copier dans un dossier/rapport.
- Inclure une mini procedure de verification quand pertinent.
- Rester factuel: pas d'invention de composants absents du repo.
