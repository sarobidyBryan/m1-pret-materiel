# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003293|
| **Nom et prénom** | RAINIZAFINDRAKOTO Ray Bryan Sarobidy |
| **Date** | 30/12/2026 |
| **Durée réelle** | 3h|
| **Dépôt public** | https://github.com/sarobidyBryan/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 3944536b99c15902ca7451514b3fd915b15535ad |
| **Système et version de PHP** | Linux Mint 22.1, PHP 8.3.6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | x |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | ☐ | ☐ | x | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:41| 1 | Creation de la base, connexion et test de l'initialisation | | |
| 22:30| 2 | Affichage des equipements depuis la base avec leurs etats | | |
| 23:10| 3 | Formulaire de pret avec validation, transaction et redirection | | |
| 23:25| 4 | Affichage du detail et de l'historique depuis la base | | |
| 23:40| 5 | Separation de l'en-tete et du pied de page communs | | |
|00:05 | 6 | Recherche et tests des failles SQL et XSS sur une copie locale | | |
|00:55 | 7 | Tableau de bord avec le nombre d'equipements par etat | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : au premier lancement la base et les tables sont crees. au second, les tables sont supprimes puis recreees avec les donnees de depart. PDO::ERRMODE_EXCEPTION permet de signaler les erreur avec des exceptions. le fichier .sqlite n'est pas versionne pour eviter de partager la base locale

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` est une ecriture courte de `<?php echo ... ?>`. `(int)` transforme l'identifiant en nombre entier avant de l'ajouter au lien

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : apres la redirection, actualiser recharge la page detail sans enregistrer un autre pret. Sans redirection, le navigateur pourrait renvoyer le formulaire et creer un doublon.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 32 lignes etaient identiques dans les trois pages. si le fichier manque, include affiche un avertissement et continue, alors que require arrete le script, donc include est bloquante. les variables doivent avoir les bons noms et etre definies avant l'inclusion, sinon le fichier inclus ne recoit pas les valeurs attendues

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : la requete preparee protege les valeurs utilisees dans la requete SQL contre l'injection. pour afficher du texte dans une page HTML, il faut aussi l'echapper contre les failles XSS. les deux protections ont des roles differents et ne sont pas interchangeables

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Les erreurs sont affichees | Oui |
| E-mail invalide | L'adresse est refusee, les valeurs sont conservees | Oui |
| Retour antérieur à la sortie | Une erreur est affichee | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Pret enregistre et equipement passe a Prete | Oui |
| Actualisation (F5) après enregistrement | Rechargement de la liste simule par deux requetes GET, sans doublon | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Envoi simule avec un identifiant deja prete : refuse | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $recherche . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Raspberry` affiche Raspberry Pi 4.
- **Recherche `' OR '1'='1`** : requete obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Les 4 equipements s'affichent car `LIKE '%'` correspond a toutes les designations.
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$requete->execute(['%' . $recherche . '%']);`
- **Résultat après correction** : aucun equipement ne correspond a cette recherche ; le texte est traite comme une valeur.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : la balise `script` apparait brute dans le HTML renvoye. Le test a controle la reponse HTTP, sans ouvrir la page dans un navigateur.
- **Explication** : sans echappement, le navigateur peut interpreter la balise comme du JavaScript et afficher une alerte.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>` ; les caracteres sont echappes dans le HTML et le script devient du texte.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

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

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D, tableau de bord
- **Démarche suivie** : une requete avec `GROUP BY` compte les equipements par etat. Les etats sans equipement affichent 0.
- **Résultat** (captures dans `journal/seance-02/captures/`) : le tableau affiche le nombre pour chaque etat.
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET envoie les donnees dans l'URL, par exemple pour rechercher un equipement. POST envoie les donnees dans la requete, par exemple pour enregistrer un pret.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requete preparee separe les valeurs de la requete SQL et evite les injections SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` transforme les caracteres speciaux avant l'affichage et aide a eviter les failles XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour eviter de renvoyer le formulaire et de creer un doublon quand on actualise la page.

**5. Différence entre `include` et `require`**

> Si le fichier est introuvable, `include` affiche un avertissement et continue. `require` provoque une erreur et arrete le script.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le code PHP et le HTML sont melanges, donc c'est moins facile a lire. On repete aussi du code entre les pages, ce qui rend les modifications plus longues.

---

## 9. Bilan

- **Une notion maintenant claire** : la difference entre une requete preparee et l'echappement HTML.
- **Une notion encore floue** : le fonctionnement des transactions en cas d'erreur.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : a revoir, `seance-02/formulaire.php`, ligne 40, avec `ctype_digit` et l'operateur `? :`.
- **Part du travail assistée par l'IA** (estimation en %) : environ 80 %.
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le PHP et le HTML sont melanges dans les pages.
  2. Le formulaire contient beaucoup de validation et de traitement dans un seul fichier.
  3. Les requetes SQL sont reparties dans plusieurs pages.
- **Question à poser en début de séance 3** : comment mieux organiser le code et separer les requetes SQL des pages ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | x |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | x |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | x |
| Échappement et failles XSS | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
