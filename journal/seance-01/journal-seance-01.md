# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003293|
| **Nom et prénom** | RAINIZAFINDRAKOTO Ray Bryan Sarobidy|
| **Date** | 22/12/2026|
| **Durée réelle** | 3h|
| **Dépôt public** | https://github.com/sarobidyBryan/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 0232c18073c5ad5f6ca0f123316a1bfb8f76f571|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | x |
| Formulaire HTML | ☐ | ☐ | ☐ | x |
| CSS (sélecteurs, boîte, priorité) | ☐ | x | ☐ | ☐ |
| Grille Bootstrap | ☐ | x | ☐ | ☐ |
| Tests responsive | ☐ | x | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 17:46| 1 | squelette liste.html complete, n'a pas pu faire la validation validator.w3.org car le site ne marche pas| difficulte a trouver les balises apres body| recherche en ligne sur la liste des balises semantiques|
| 21:00| 2 | creation d'une formulaire avec utilisation des id et name avec verification au submit| | |
| 21:37| 3 | Ajout de Bootstrap a la liste et au formulaire | | |
| 22:28| 4 | Test responsive et captures de la liste et du formulaire | Le tableau peut depasser sur mobile | Ajout de table-responsive |
| 22:55 | 5 | Creation de la page detail avec la fiche et l'historique | | |
| 23:40| 6 | Ajout du theme sombre avec un bouton | faire changer la valeur et contenu| faire chnager a l'envenement au click|

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport adapte la largeur de la page a l'ecran et il faut separer thead et tbody pour separer les titres des colonnes du contenu du tableau

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id sert a identifier un element dans la page et doit etre unique. ici par exemple ca a le lier a un label. name sert a donner un nom a la valeur envoyee par le formulaire. PHP utilise name pour recuperer cette valeur

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie en dessous de 768 px. La classe navbar-expand-md fixe cette limite

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1 (exemple fictif a adapter)

- **Partie / niveau** : partie 6, defi A
- **Essai seul avant le prompt** (durée, résultat) : 15 minutes J'ai ajoute un bouton mais je ne savais pas comment changer le theme au clic
- **Prompt envoyé** : comment utiliser un bouton javascript pour alterner entre les themes clair et sombre de Bootstrap 5 avec data-bs-theme?Explique les etapes simplement
- **Réponse retenue** (résumé) : utiliser un evenement click pour changer l'attribut data-bs-theme entre dark et light, puis adapter le texte du bouton
- **Réponse rejetée ou modifiée**je n'ai pas ajoute de sauvegarde du theme, car ce n'etait pas demande.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : j'ai verifie la syntaxe et teste la bascule entre les deux valeurs
- **Apprentissage** (une phrase, avec vos mots) : j'ai compris que javascript peut changer des contenus quand des evenements se passent

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, theme sombre
- **Démarche suivie** : ajout d'un bouton et d'un script pour changer data-bs-theme entre dark et light
- **Résultat** (captures dans `journal/seance-01/captures/`) : bouton ajoute sur les trois pages
- **Limites constatées** : le theme revient au clair quand on change de page ou recharge.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header contient l'en-tete, nav les liens de navigation, main le contenu principal et footer le pied de page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Pour relier le texte au champ. Quand on clique sur le label, le champ est selectionne

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> A 500 px, la colonne prend toute la largeur. a 900 px, elle prend la moitie

**4. Différence entre `container` et `container-fluid`**

> container centre le contenu avec une largeur limitee. container-fluid prend toute la largeur disponible.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> A priorite egale, la regle chargee en dernier gagne

**6. Intérêt et coût d'un framework CSS**

> Un framework permet de creer une interface plus vite. cout: il faut apprendre ses classes et charger ses fichiers

---

## 7. Bilan

- **Une notion maintenant claire** : la difference entre id et name dans un formulaire.
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :15
- **Question à poser en début de séance 2** : comment recuperer en PHP les valeurs envoyees par le formulaire ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | x |
| Formulaire HTML | ☐ | ☐ | ☐ | x |
| CSS (sélecteurs, boîte, priorité) | ☐ | x | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | x | ☐ |
| Tests responsive | ☐ | ☐ | x | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
