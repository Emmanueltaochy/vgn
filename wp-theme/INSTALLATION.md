# Installer le thème VGN Concept

WordPress est déjà en place. Il reste à poser le thème.

## 1. Téléverser et activer

1. `Apparence` → `Thèmes` → `Ajouter un thème` → `Téléverser un thème`
2. Choisir `vgn-concept.zip`, puis `Installer maintenant`
3. `Activer`

À l'activation, le thème crée les quatre pages dont il a besoin si elles
n'existent pas déjà — Accueil, Agriculture, Numérisation 3D, Audiovisuel —
et règle Accueil comme page d'accueil du site. Un message le récapitule.
Si le site avait déjà une page d'accueil définie, le thème n'y touche pas :
il faut alors choisir `Réglages` → `Lecture` → `Une page statique` → Accueil.

## 2. Permaliens

`Réglages` → `Permaliens` → `Titre de la publication` → `Enregistrer`.

Les adresses deviennent `/agriculture/` plutôt que `/?page_id=12`.

## 3. Modifier le contenu

Tout se passe dans le menu **VGN Concept**, pas dans l'éditeur de pages.
Cinq onglets : Général, Accueil, Agriculture, Numérisation 3D, Audiovisuel.

- Les textes se modifient directement.
- Les photos se choisissent dans la médiathèque (bouton `Choisir une image`).
- Les vidéos acceptent n'importe quelle adresse YouTube collée telle quelle.
- Les listes — prestations, questions fréquentes, livrables, étapes — se
  complètent ligne par ligne : `Ajouter`, `Monter`, `Supprimer`.
- Un champ vidé revient à son texte d'origine. Rien n'est jamais perdu.

Les modifications sont visibles immédiatement sur le site, sans cache à vider.

## 4. Demandes de devis

Les formulaires du site enregistrent chaque demande dans
`VGN Concept` → `Demandes de devis`, puis l'envoient par e-mail à l'adresse
de `Réglages` → `Général` → `Adresse de messagerie d'administration`.

L'enregistrement est fait avant l'envoi : même si l'e-mail se perd, la demande
est conservée.

**À prévoir :** `wp_mail()` part depuis le serveur d'hébergement et finit
souvent en indésirable. Une extension SMTP (WP Mail SMTP, Post SMTP) réglée
sur la vraie boîte de l'entreprise règle la question. C'est le seul plugin
que je recommande d'ajouter.

## 5. Liens légaux

Les trois liens du pied de page (Mentions légales, Confidentialité, Cookies)
sont inertes tant qu'aucun menu ne leur est assigné. Pour les activer :
`Apparence` → `Menus`, créer un menu avec les pages voulues, l'assigner à
l'emplacement `Liens légaux (pied de page)`.

## 6. Ce qu'il ne faut pas faire

- Ne pas modifier les fichiers du thème depuis `Apparence` → `Éditeur de
  fichiers` : la prochaine mise à jour du thème écraserait les changements.
- Ne pas supprimer les pages Accueil, Agriculture, Numérisation 3D ou
  Audiovisuel : leurs gabarits sont liés à leur adresse.
