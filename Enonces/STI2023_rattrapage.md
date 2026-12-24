<!-- nav-start -->
[← STI2023_8h30](STI2023_8h30.md) · [Accueil (readme.md)](../readme.md) · [STI2024_8h30 →](STI2024_8h30.md)
<!-- nav-end -->

# Examen du Baccalauréat — Session 2023 (Épreuve Pratique — Rattrapage)

- **Organisme** : République Tunisienne — Ministère de l'Éducation
- **Épreuve** : Épreuve pratique
- **Matière** : Systèmes et Technologies de l'Informatique
- **Section** : Sciences de l'informatique
- **Session** : 2023 (Rattrapage)
- **Coefficient de l'épreuve** : 1.2
- **Durée** : 2h
- **Archive associée** : `Sujets/sti-rattrapage-2023.rar`

---

## Important

- Toutes les ressources à utiliser se trouvent dans le répertoire **« Ressources »** situé sur la racine du disque **C**.
- Il est demandé au candidat de :
  - créer, dans le répertoire du serveur web local (`www` ou équivalent), un dossier de travail en le nommant `"SW<votre numéro d'inscription>"` où seront enregistrés tous les documents à réaliser.
  - copier, dans le dossier de travail, le fichier `"Sti.rar"` situé dans `"C:\Ressources"`, puis extraire son contenu, en utilisant le mot de passe `"zt832j"`, dans ce même dossier de travail.
  - s'assurer que le contenu extrait est formé de deux fichiers : `"gestioncolis.sql"` et `"mesStyles.css"`.
  - vérifier à la fin de l'épreuve que tous les fichiers créés sont stockés dans le dossier de travail.

---

## Présentation du problème

**RapideCol** est une société chargée de la livraison des colis déposés par ses clients (expéditeurs) à envoyer à des destinataires. Elle se propose d'informatiser ses activités en créant un site web permettant de réaliser les opérations suivantes :

- enregistrement d'un colis,
- suivi des colis déposés.

---

## Travail demandé

### Partie A : Manipulation de la base de données

Afin de gérer ses activités, la société utilise la base de données décrite par la représentation textuelle suivante :

- **expediteur** (<u>cinExp</u>, nomExp, telExp)
- **transporteur** (<u>idTrans</u>, nomTrans, telTrans)
- **colis** (<u>idColis</u>, dateColis, nomDest, adrDest, codePostal, fragile, etat, cinExp#, idTrans#)

La description des différents champs est présentée dans le tableau suivant :

| Champ | Type | Description |
| :--- | :--- | :--- |
| `cinExp` | Chaîne de 8 caractères | Numéro de CIN d'un expéditeur. |
| `nomExp` | Chaîne de 100 caractères | Nom et prénom d'un expéditeur. |
| `telExp` | Chaîne de 8 caractères | Numéro de téléphone d'un expéditeur. |
| `idTrans` | Chaîne de 5 caractères | Identifiant d'un transporteur. |
| `nomTrans` | Chaîne de 100 caractères | Nom d'un transporteur. |
| `telTrans` | Chaîne de 8 caractères | Numéro de téléphone d'un transporteur. |
| `idColis` | Entier (auto-incrémenté) | Identifiant d'un colis. |
| `dateColis` | Date et heure | Date et heure du dépôt d'un colis par un expéditeur. |
| `nomDest` | Chaîne de 100 caractères | Nom et prénom d'un destinataire. |
| `adrDest` | Chaîne de 100 caractères | Adresse d'un destinataire. |
| `codePostal` | Entier | Code postal de la ville d'un destinataire. |
| `fragile` | Caractère | Fragilité d'un colis qui est égale à `"F"` lorsque le colis est fragile et est égale à `"N"` dans le cas contraire. |
| `etat` | Entier | Etat de livraison d'un colis : égale à **0** si le colis est `"Non livré"` et **1** dans le cas contraire (par défaut égale à **0**). |

1. **Importation de la base de données :**
   - **a)** Créer une base de données en lui attribuant le nom `"BD<votre numéro d'inscription>"`.
   - **b)** Importer dans cette base de données, le fichier `"gestioncolis.sql"` situé dans ton dossier de travail.
   - **c)** Etablir les relations entre les différentes tables selon la représentation textuelle fournie.
2. Exporter cette base de données au format SQL.

---

### Partie B : Création des documents Web

#### Consignes

- Toutes les fonctions JavaScript doivent être enregistrées dans un fichier nommé `"controles.js"`.
- Toutes les règles CSS définissant des styles de mise en forme doivent être enregistrées dans le fichier `"mesStyles.css"`.
- Toutes les pages HTML à créer doivent être attachées au fichier `"mesStyles.css"`.
- Le clic sur le bouton `"Annuler"` de chaque formulaire à créer, permet d'initialiser les champs.

#### 1) Page d'index du site

**a)** Créer la page `"index.html"` en respectant la disposition suivante :

```text
+-------------------------------------------------------------------+
| Zone1 : <header>                                                  |
+---------------+---------------------------------------------------+
| Zone2 : <nav> | Zone3 : <section>                                 |
|               |                                                   |
|               |                                                   |
+---------------+---------------------------------------------------+
| Zone4 : <footer>                                                  |
+-------------------------------------------------------------------+
```

Sachant que :

- **Zone1** : un élément `<header>` qui représente l'entête de la page et contenant le texte `"Livraison rapide des colis"` comme étant le titre du site.
- **Zone2** : un élément `<nav>` qui représente le volet de navigation et contenant les liens hypertextes suivants :
  - **Enregistrement d'un colis** (*servira de lien vers la page `"enregistrement.html"`*).
  - **Suivi des colis** (*servira de lien vers la page `"suivi.html"`*).
- **Zone3** : un élément `<section>` qui représente la zone d'affichage des différentes pages web et contenant par défaut la page `"enregistrement.html"`.
- **Zone4** : un élément `<footer>` qui représente le pied de page du site et contenant le texte `"Contactez-nous à l'adresse mail support@rapidecol.tn"`.

**b)** Ajouter une règle de style CSS afin d'appliquer au titre du site une transformation sous forme d'une translation de **20%** qui se déclenche en survolant la souris au-dessus.

#### 2) Enregistrement d'un nouveau colis

**a)** Créer la page `"enregistrement.html"` permettant d'enregistrer un nouveau colis via le formulaire suivant :

![Aperçu du formulaire enregistrement.html](images/STI2023_rattrapage_enregistrement.svg)

Sachant que :

- La zone de saisie relative au champ `"Code postal"` est de type **number**.
- Les attributs `"value"` des boutons radio (**Oui** et **Non**) relatifs à la fragilité d'un colis, ont respectivement les valeurs `"F"` et `"N"`.
- Les éléments de la liste déroulante relative au transporteur ont les propriétés suivantes :

| Elément | L'attribut `"value"` |
| :--- | :--- |
| FastColis | `AE512` |
| Express Service | `BC542` |
| RapideLiv | `B2355` |

- Le clic sur le bouton `"Ajouter"` fait appel à :
  - une fonction JavaScript nommée `"verif1"`,
  - un fichier intitulé `"enregistrement.php"`.

**b)** Ajouter les règles de style CSS afin d'appliquer les mises en forme suivantes :

- largeur = **70px**, pour les zones de saisie relatives aux champs `"Cin"` et `"Code Postal"`.
- taille de police = **14px**, pour les quatre zones de saisie.

**c)** Développer, dans le fichier `"controles.js"`, la fonction `"verif1"` afin de s'assurer de la validité des champs du formulaire tout en respectant les contrôles suivants :

| Champ | Contrôle |
| :--- | :--- |
| Cin | Une chaîne de **8** chiffres dont le premier est `"0"` ou `"1"`. |
| Nom & prénom | Une chaîne de **10** à **100** caractères comportant uniquement des lettres et des espaces et composée au moins de deux mots. |
| Adresse | Une chaîne de **10** à **100** caractères et composée au moins de deux mots séparés par un espace. |
| Code postal | Un nombre de **4** chiffres. |
| Fragile | Sélection obligatoire de la fragilité d'un colis. |
| Transporteur | Sélection obligatoire d'un transporteur. |

**d)** Créer le fichier `"enregistrement.php"` permettant d' :

- afficher le message `"Erreur : Expéditeur inexistant !"` dans le cas où la valeur du `"Cin"` saisie n'existe pas dans la base,

ou bien,

- ajouter les données relatives au nouveau colis, tout en attribuant la **date système** au champ `"dateColis"`, puis d'afficher le message `"Enregistrement réalisé avec succès"`.

#### 3) Suivi des colis

**a)** Créer la page `"suivi.html"` permettant d'afficher, via le formulaire suivant, les informations relatives aux colis qui répondent aux critères indiqués :

![Aperçu du formulaire suivi.html](images/STI2023_rattrapage_suivi.svg)

Sachant que :

- Les deux zones de saisie relatives au champ `"Période de dépôt entre les dates"` sont de type **date**.
- La case à cocher `"Non livré"` doit être **cochée par défaut**.
- Le clic sur le bouton `"Afficher"` fait appel à un fichier intitulé `"suivi.php"`.

**b)** Créer le fichier `"suivi.php"` permettant d'afficher, selon le format ci-après, la liste des colis qui répondent aux critères choisis (*Période de dépôt* et *Etat de livraison*) :

| Colis | Date dépôt | Destinataire | Adresse destinataire | Etat |
| :--- | :--- | :--- | :--- | :--- |
| `<idColis>` | `<dateColis>` | `<nomDest>` | `<adrDest> - <codePostal>` | `[message]` |

Sachant que le `[message]` à afficher est `"Livré"` si la valeur du champ `<etat>` du colis correspondant est égal à **1** et `"Non livré"` dans le cas contraire.

> **N.B.** : Le candidat n'est pas appelé à présenter la liste des colis sous forme d'un tableau avec bordure.

---

## Grille d'évaluation

| Question | Partie A — 1.a | Partie A — 1.b | Partie A — 1.c | Partie A — 2 | Partie B — 1.a | Partie B — 1.b | Partie B — 2.a | Partie B — 2.b | Partie B — 2.c | Partie B — 2.d | Partie B — 3.a | Partie B — 3.b |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **Point(s)** | 0.5 | 0.5 | 0.5 | 0.5 | 2.25 | 0.5 | 3 | 2 | 2.75 | 2.5 | 1.5 | 3.5 |

---

<!-- nav-start -->
[← STI2023_8h30](STI2023_8h30.md) · [Accueil (readme.md)](../readme.md) · [STI2024_8h30 →](STI2024_8h30.md)
<!-- nav-end -->
