# MLD — SkillSwap

VILLE (**id_ville**, nom)

UTILISATEUR (**id_utilisateur**, nom, prenom, email, mot_de_passe, bio, #id_ville)

COMPETENCE (**id_competence**, nom, description)

UTILISATEUR_COMPETENCE (**#id_utilisateur, #id_competence**, type, niveau)
  -- type = 'offerte' ou 'recherchee'

ECHANGE (**id_echange**, date_echange, duree_heures, statut, #id_demandeur, #id_offreur, #id_competence)

MESSAGE (**id_message**, contenu, date_envoi, #id_expediteur, #id_destinataire)

AVIS (**id_avis**, note, commentaire, date_avis, #id_echange, #id_auteur)

Légende : **gras** = clé primaire (PK), # = clé étrangère (FK)

## Relations
- VILLE 1-N UTILISATEUR : `id_ville` migre dans UTILISATEUR.
- UTILISATEUR N-N COMPETENCE : table de liaison UTILISATEUR_COMPETENCE.
- ECHANGE relie deux utilisateurs (`id_demandeur`, `id_offreur` → UTILISATEUR) et une COMPETENCE.
- MESSAGE : `id_expediteur` et `id_destinataire` → UTILISATEUR.
- AVIS : lié à un ECHANGE, `id_auteur` → UTILISATEUR.
