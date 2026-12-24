<!-- nav-start -->
[← STI2026_11h30](STI2026_11h30.md) · [Accueil (readme.md)](../readme.md)
<!-- nav-end -->

# Baccalauréat 2026 — Épreuve Pratique STI (Rattrapage / Contrôle)

- **République Tunisienne** — Ministère de l'Éducation
- **Examen** : Baccalauréat — Session 2026 (Rattrapage / Session de contrôle)
- **Épreuve Pratique** : Systèmes et Technologies de l'Informatique
- **Section** : Sciences de l'informatique
- **Durée** : 2h
- **Coefficient** : 1.2
- **Archive associée** : `Sujets/Sti-rattrapage-2026.rar`

---

> **Important :**
> - Toutes les ressources à utiliser se trouvent dans le dossier « Ressources » situé sur la racine du disque C.
> - Il est demandé au candidat de :
>   - créer, dans le dossier du serveur web local (`www` ou équivalent), un dossier de travail en le nommant `"SW<votre numéro d'inscription>"` où seront enregistrés tous les documents à réaliser.
>   - copier, dans le dossier de travail, le fichier `"Sti.rar"` situé dans `"C:\Ressources"`, puis extraire son contenu, en utilisant le mot de passe `"a3642r"`, dans ce même dossier de travail.
>   - s'assurer que le contenu extrait est formé de **quatre fichiers** : `"modele.png"`, `"icone1.png"`, `"icone2.png"` et `"mesStyles.css"`.
>   - vérifier à la fin de l'épreuve que tous les fichiers créés sont stockés dans le dossier de travail.

---

Une startup, spécialisée dans le développement de modèles d'intelligence artificielle (IA), propose de créer un site web permettant de réaliser les opérations suivantes :

- Ajouter un nouveau modèle IA.
- Mesurer la performance d'un modèle IA.
- Afficher les performances des modèles IA.

## Travail demandé

### Étape 1 : Manipulation de la base de données

Le concepteur du site utilise une base de données simplifiée décrite par la représentation textuelle suivante :

- **type** (<u>idType</u>, nomType)
- **modele** (<u>idMod</u>, nomMod, idType#)
- **version** (<u>idVer</u>, libVer, dateVer, idMod#)
- **secteur** (<u>idSec</u>, nomSec)
- **performance** (<u>idVer#</u>, <u>idSec#</u>, <u>datePer</u>, valPre, latence)

La description des différents champs est présentée dans le tableau suivant :

| Champ | Type et propriété(s) | Description |
| :--- | :--- | :--- |
| `idType` | Chaîne de 3 caractères | Identifiant d'un type de modèle IA. |
| `nomType` | Chaîne de 100 caractères, unique | Nom d'un type de modèle IA. |
| `idMod` | Chaîne de 5 caractères | Identifiant d'un modèle IA. |
| `nomMod` | Chaîne de 100 caractères, unique | Nom d'un modèle IA. |
| `idVer` | Entier, auto-incrémenté dans la table **version** | Identifiant d'une version d'un modèle IA. |
| `libVer` | Chaîne de 100 caractères, unique | Libellé d'une version d'un modèle IA. |
| `dateVer` | Date | Date de publication d'une version d'un modèle IA. |
| `idSec` | Entier | Identifiant d'un secteur d'exploitation d'un modèle IA. |
| `nomSec` | Chaîne de 100 caractères, unique | Nom d'un secteur d'exploitation d'un modèle IA. |
| `datePer` | Date et heure | Date de mesure de la performance d'une version d'un modèle IA. |
| `valPre` | Entier | Valeur de la précision d'une version d'un modèle IA. |
| `latence` | Caractère | Evaluation du temps nécessaire, à une version d'un modèle IA, pour produire une réponse. |

**Travail à faire :**

1. Créer une base de données en lui attribuant le nom `"BD<votre numéro d'inscription>"`.
2. Créer les tables en se référant à la représentation textuelle et au tableau de description des champs.
3. Insérer les lignes ci-dessous dans les tables appropriées :

**Table `"type"`**

| idType | nomType |
| :--- | :--- |
| `N01` | `LLM` |
| `V02` | `Machine learning` |
| `14R` | `Génératif` |

**Table `"modele"`**

| idMod | nomMod | idType |
| :--- | :--- | :--- |
| `001` | `GPT` | `14R` |
| `002` | `LLaMa` | `N01` |
| `003` | `Random Forest` | `V02` |

**Table `"version"`**

| idVer | libVer | dateVer | idMod |
| :---: | :--- | :---: | :--- |
| `1` | `GPT-3.5` | `2022-12-30` | `001` |
| `2` | `GPT-4` | `2023-03-30` | `001` |
| `3` | `LLaMa2` | `2023-07-01` | `002` |

**Table `"secteur"`**

| idSec | nomSec |
| :---: | :--- |
| `1` | `Education` |
| `2` | `Santé` |
| `3` | `Industrie` |

4. Exporter cette base de données au format **sql** dans votre dossier de travail.

---

### Étape 2 : Création des documents Web

> **Consignes :**
> - Toutes les fonctions JavaScript doivent être enregistrées dans un nouveau fichier `"mesControles.js"`.
> - Toutes les règles CSS doivent être enregistrées dans le fichier `"mesStyles.css"`.
> - Toutes les pages HTML doivent être reliées au fichier `"mesStyles.css"`.
> - Les pages `"modele.html"` et `"mesure.html"` doivent être reliées au fichier `"mesControles.js"`.
> - Le clic sur le bouton `"Annuler"` de chaque formulaire à créer permet d'initialiser les champs.

#### 1) La page index du site

a) Créer la page `"index.html"` tout en respectant la disposition ci-après :

```text
+--------------------------------------+
|              <header>                |
|  +--------------------------------+  |
|  |             <img>              |  |
|  +--------------------------------+  |
+--------------------------------------+
+--------------------------------------+
|               <main>                 |
|                <h1>                  |
|  +-------+  +---------------------+  |
|  | <nav> |  |      <section>      |  |
|  |       |  |                     |  |
|  |       |  |                     |  |
|  +-------+  +---------------------+  |
+--------------------------------------+
```

Sachant que :
- L'élément `<img>` contient l'image nommée `"modele.png"` située dans votre dossier de travail.
- L'élément `<h1>` contient le texte `"Gestion des modèles IA"`.
- L'élément `<nav>` comporte les liens hypertextes suivants sous forme d'une liste à puces :
  - **Ajout d'un modèle** (servira de lien vers la page `"modele.html"`).
  - **Mesure de performance** (servira de lien vers la page `"mesure.html"`).
  - **Performance des modèles** (servira de lien vers la page `"performance.php"`)
- L'élément `<section>` représente la zone d'affichage des différentes pages web et contient par défaut la page `"modele.html"`.

b) Ajouter au fichier `"mesStyles.css"`, les règles permettant d'appliquer les mises en forme suivantes :

| Élément | Mise en forme |
| :--- | :--- |
| `<h1>` | Alignement centré. |
| `<li>` | Style de puce : image nommée `"icone1.png"`.<br>Au survol de la souris, l'image `"icone1.png"` sera remplacée par `"icone2.png"`. |
| `<nav>` | Alignement à gauche. |
| `<section>` | Alignement à droite. |

#### 2) Ajout d'un modèle

a) Créer la page `"modele.html"` qui permet d'ajouter un modèle IA via le formulaire ci-dessous :

![Aperçu du formulaire modele](images/STI2026_rattrapage_modele.svg)

Sachant que :
- Les éléments et les valeurs de la liste déroulante relatifs aux types des modèles IA sont définis dans la table `"type"` présentée dans la question **3)** de l'**Étape 1**.
- Lors du chargement de la page, on fait appel à la fonction JavaScript intitulée `"initialiser"`.
- Le clic sur le bouton `"Enregistrer"` fait appel à la fonction JavaScript `"controle1"` et au fichier `"modele.php"`.

b) Ajouter au fichier `"mesStyles.css"`, les règles permettant d'appliquer les mises en forme suivantes :

| Objet | Mise en forme |
| :--- | :--- |
| Les labels | Marge des quatre cotés : **3px**<br>Comportement d'affichage : **inline-block** |
| Les deux boutons | Couleur d'arrière-plan : **#6D258E**<br>Couleur du texte : **#FFFFFF** |

c) Développer, dans le fichier `"mesControles.js"` les fonctions suivantes :
- `"initialiser"` permettant d'afficher la date système dans le champ `"Date de la version"`,
- `"controle1"` permettant de s'assurer de la validité des champs du formulaire tout en respectant les contrôles suivants :

| Champ | Contrôle |
| :--- | :--- |
| Identifiant du modèle IA | Une chaîne non vide, comportant au maximum **5** caractères qui doivent être uniquement des lettres ou uniquement des chiffres. |
| Nom du modèle IA | Une chaîne contenant au moins **3** caractères.<br>Les caractères permis sont : les lettres, les chiffres, l'espace, le symbole `"."` et le symbole `"-"`. |
| Type du modèle IA | Sélection obligatoire d'un type. |
| Libellé de la version | Même contrôle que celui du champ `"Nom du modèle IA"`. |

d) Créer le fichier `"modele.php"` permettant d' :
- afficher le message `" Erreur: la version existe déjà! "` dans le cas où le libellé de la version existe déjà dans la base de données,

ou bien,
- insérer les données du nouveau modèle et sa version, dans le cas où l'identifiant et le nom du modèle n'existent pas dans la base de données, puis afficher le message `" Ajout du modèle et sa version avec succès "`,

ou bien,
- insérer les données de la nouvelle version du modèle concerné, dans le cas où l'identifiant et le nom du modèle existent dans la base de données, puis afficher le message `" Ajout de la version du modèle avec succès "`,

ou bien,
- afficher le message `" Vérifier les données "` dans le cas contraire.

#### 3) Mesure de performance

a) Créer la page `"mesure.html"` qui permet d'enregistrer la mesure de performance d'une version d'un modèle pour un secteur d'exploitation, via le formulaire suivant :

![Aperçu du formulaire mesure](images/STI2026_rattrapage_mesure.svg)

Sachant que :
- Les éléments et les valeurs de la liste déroulante relatifs aux secteurs d'exploitation sont définis dans la table `"secteur"` présentée dans la question **3)** de l'**Étape 1**.
- La zone de saisie relative au champ `"Valeur de la précision"` est de type **number** dont les valeurs varient de **1** à **100**.
- Les valeurs du champ `"Latence"` sont `"F"` pour `"Faible"`, `"M"` pour `"Moyenne"` et `"E"` pour `"Elevée"`.
- Le clic sur le bouton `"Enregistrer"` fait appel à la fonction JavaScript `"controle2"` et au fichier `"mesure.php"`.

b) Développer, dans le fichier `"mesControles.js"`, la fonction `"controle2"` afin de s'assurer de la validité des champs du formulaire tout en respectant les contrôles suivants :

| Champ | Contrôle |
| :--- | :--- |
| Libellé de la version | Même contrôle que celui de la question **2-c**. |
| Secteur d'exploitation | Sélection obligatoire d'un secteur. |
| Latence | Sélection obligatoire d'une valeur. |

c) Créer le fichier `"mesure.php"` permettant d' :
- afficher le message `" Version inexistante "` dans le cas où le libellé de la version n'existe pas dans la base de données,

ou bien,
- insérer les données relatives à la nouvelle mesure de performance, puis afficher le message `" Mesure enregistrée avec succès "`. Sachant que le champ `"datePer"` aura comme valeur la date et l'heure système.

#### 4) Performance des modèles

Créer la page `"performance.php"` qui permet d'afficher pour chaque modèle IA, la moyenne des valeurs du champ `"valPre"`, selon le format suivant :

| Modèle | Moyenne de la précision |
| :--- | :---: |
| `<nomMod>` | `[moyenne]` |

> **N.B. :** `[moyenne]` désigne la moyenne des valeurs du champ `"valPre"`.

---

## Grille d'évaluation

| Question | Manipulation de la base de données | Web — Q1 | Web — Q2 | Web — Q3 | Web — Q4 |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Points** | **2.25** | **3** | **9.5** | **4** | **1.25** |

---

<!-- nav-start -->
[← STI2026_11h30](STI2026_11h30.md) · [Accueil (readme.md)](../readme.md)
<!-- nav-end -->
