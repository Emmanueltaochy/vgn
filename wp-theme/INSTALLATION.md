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

## 5. Pages légales

Le thème crée deux pages **en brouillon** : `Mentions légales` et
`Politique de confidentialité`. Elles sont en brouillon parce que leur texte
comporte des mentions à compléter, repérables en cherchant `À COMPLÉTER` :
raison sociale, SIRET, hébergeur, numéro d'exploitant UAS, assureur, médiateur.

Une fois complétées et relues :

1. `Pages` → ouvrir chacune → `Publier`
2. `Apparence` → `Menus` → créer un menu contenant les deux pages
3. l'assigner à l'emplacement `Liens légaux (pied de page)`

Tant qu'aucun menu n'est assigné, le pied de page affiche trois intitulés
inertes, comme la maquette d'origine.

**Ces textes sont un point de départ, pas un avis juridique.** Ils sont écrits
pour l'activité décrite sur le site — exploitation de drone à La Réunion,
formulaire de devis, vidéos YouTube intégrées — et demandent une relecture.

## 6. Deux points à arbitrer sur les cookies

Le site n'utilise aucun outil de mesure d'audience ni pixel publicitaire.
Restent deux chargements venant de Google, décrits honnêtement dans la page
de confidentialité :

- **Les vidéos YouTube de fond se lancent dès l'ouverture de la page.**
  YouTube peut donc déposer des cookies avant toute action du visiteur, ce
  qui relève du consentement préalable. Deux corrections possibles, à
  demander : basculer les lecteurs sur `youtube-nocookie.com`, qui ne dépose
  rien tant que la vidéo n'est pas lancée, ou ajouter un bandeau de
  consentement.
- **Les polices sont chargées depuis Google Fonts**, ce qui transmet
  l'adresse IP du visiteur à Google. Les héberger avec le thème supprime ce
  transfert et accélère l'affichage.

Ni l'une ni l'autre n'est faite pour l'instant : ce sont des choix, pas des
oublis.

## 7. Ce qu'il ne faut pas faire

- Ne pas modifier les fichiers du thème depuis `Apparence` → `Éditeur de
  fichiers` : la prochaine mise à jour du thème écraserait les changements.
- Ne pas supprimer les pages Accueil, Agriculture, Numérisation 3D ou
  Audiovisuel : leurs gabarits sont liés à leur adresse.
- Ne pas publier les pages légales avant d'avoir remplacé toutes les mentions
  `À COMPLÉTER` : une mention légale incomplète vaut mieux non publiée.
