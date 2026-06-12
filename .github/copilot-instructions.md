# Contexte Projet - Five M2L (BTS SIO SLAM)

## Objectif fonctionnel
Application web MVC en PHP pour gerer un centre de futsal:
- inscription/connexion des joueurs
- creation et gestion d'equipes
- inscription des equipes aux tournois
- generation de poules (4x4)
- gestion des matchs et saisie des resultats
- progression en phases finales
- panel admin pour validation/organisation

## Stack technique
- PHP 8.x (WAMP)
- MySQL (base: `tournoi_five`)
- PDO (requetes preparees)
- Front controller: `public/index.php`
- Vues PHP server-side + CSS dans `public/css/style.css`

## Architecture (source de verite)
- Routeur principal: `public/index.php`
- Controleurs: `controllers/`
- Modeles: `models/`
- Vues: `views/` (layout commun: `views/layout.php`)
- Config DB: `config/database.php`

Toujours respecter le flux MVC existant:
1. `index.php?action=...`
2. Controleur
3. Modele
4. Vue via `views/layout.php`

## Actions routees principales
- Public: `accueil`
- Auth: `connexion`, `traiter_connexion`, `deconnexion`, `inscription`, `traiter_inscription_joueur`
- Profil: `profile`, `traiter_profile`
- Equipes: `equipe`, `creer_equipe`, `rejoindre_equipe`, `quitter_equipe`
- Tournoi: `tournoi`, `inscription_tournoi`
- Matchs: `saisir_resultat`, `traiter_saisir_resultat`
- Admin: `admin_panel`, `accepter_equipe`, `refuser_equipe`, `admin_creer_tournoi`, `admin_supprimer_tournoi`, `admin_generer_poules`, `traiter_editer_tournoi`, `traiter_editer_equipe`, `admin_supprimer_equipe`, `voir_poules`

Quand tu proposes une nouvelle fonctionnalite, d'abord verifier si une action route existe deja avant d'en creer une nouvelle.

## Conventions session a privilegier
Cles utilisees dans le projet:
- `id_joueur`: identifiant joueur connecte (reference principale)
- `is_admin`: 1 si admin
- `idTeam`: equipe du joueur
- `nomTeam`: nom equipe
- `pseudo_joueur`: pseudo affiche
- messages flash: `flash_message_succes`, `flash_message_erreur`

Important:
- privilegier `id_joueur` comme reference d'authentification
- conserver la compatibilite avec les cles historiques deja presentes
- eviter d'introduire de nouvelles cles session sans necessite

## Regles de code pour ce repo
- Ne pas casser les signatures publiques des methodes des Modeles/Controleurs existants.
- Eviter les renommages globaux non demandes.
- Preserver le style PHP actuel (procedural dans les vues, classes statiques dans les modeles).
- Ajouter des validations serveur sur toutes les donnees `$_POST`/`$_GET`.
- Toujours utiliser `htmlspecialchars()` pour l'affichage de donnees utilisateur.
- Favoriser les requetes preparees PDO.
- Pour une redirection, utiliser `header(...)` puis `exit;`.

## Regles metier clefs
- Un tournoi contient max 16 equipes.
- Tirage de poules possible uniquement a 16 equipes.
- Phases: poule -> quart -> demi -> finale.
- Saisie resultat match: reservee au capitaine d'une equipe participante.
- Saisie autorisee seulement apres l'heure du match + 2h (logique deja en place dans `MatchController`).

## Fichiers utilitaires / debug
Plusieurs scripts a la racine servent au debug DB et aux donnees de test:
- `create_test_tournament.php`, `create_test_match.php`
- `debug_match.php`, `debug_session.php`
- `fix_match.php`, `set_match_time.php`, etc.

Ne pas les melanger avec le code de production du routeur MVC sauf demande explicite.

## Points d'attention connus
- Le fichier `config/database.php` contient une syntaxe atypique dans `Connexion()` (accolade en trop). Avant toute modif liee a la connexion DB, verifier la syntaxe PHP reelle et la corriger proprement si necessaire.
- Le projet contient des traces de conventions historiques (`$_SESSION['joueur']`) et des conventions actuelles (`$_SESSION['id_joueur']`). En cas de correction, harmoniser progressivement sans regression.

## Attendu pour les futures reponses IA
Quand on demande une modification:
1. identifier les fichiers exacts impactes (modele/controleur/vue)
2. proposer une correction minimale et compatible
3. verifier les regressions potentielles (session, routes, statut tournoi/match)
4. si pertinent, ajouter un mini script de verification reproductible

Quand on demande un diagnostic:
- donner d'abord la cause probable
- ensuite les fichiers/lignes a verifier
- puis la correction precise
- enfin une procedure de test courte (URL/action + resultat attendu)

## Modes complementaires actifs
- Mode debug rapide: `.github/instructions/debug-rapide.instructions.md`
	- a privilegier pour les demandes de correction, erreur, bug, verification, comportement incoherent
	- format attendu: cause probable -> fichiers cibles -> correction minimale -> test court
- Mode academique BTS: `.github/instructions/bts-academique.instructions.md`
	- a privilegier pour les demandes de dossier, oral, documentation, justification technique
	- format attendu: contexte -> analyse -> solution -> tests -> conclusion
