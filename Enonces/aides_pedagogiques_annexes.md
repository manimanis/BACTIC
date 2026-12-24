# Annexes pédagogiques — 4ᵉ année Sciences de l’informatique (2024–2025)

Conversion en Markdown du document PDF fourni. La mise en page a été adaptée pour conserver les rubriques et tableaux de référence.

# Annexe HTML5

## Éléments de 1er niveau
| Élément | Description |
|---|---|
| `<html>` | Représente la racine d’un document HTML. |
| `<head>` | Conteneur de métadonnées placé entre `<html>` et `<body>`. |
| `<body>` | Définit le corps du document. |

## Éléments d’en-tête
| Élément | Description |
|---|---|
| `<link>` | Définit la relation entre le document actuel et une ressource externe. Attributs : `href`, `rel`, `type`. |
| `<meta>` | Définit les métadonnées du document. Attributs : `charset`, `name`, `content`. |
| `<script>` | Intègre un script côté client (JavaScript). Attributs : `src`, `type`. |
| `<style>` | Définit les informations de style (CSS) pour un document. Attributs : `type`, `media`. |
| `<title>` | Définit le titre du document. |

## Éléments de structuration d’une page web
| Élément | Description |
|---|---|
| `<header>` | Conteneur pour le contenu d’introduction ou un ensemble de liens de navigation. |
| `<nav>` | Définit un ensemble de liens de navigation. |
| `<footer>` | Définit un pied de page pour un document ou une section. |
| `<section>` | Définit une section dans un document. |
| `<article>` | Spécifie un contenu indépendant et autonome. |
| `<aside>` | Définit un contenu en dehors du contenu principal, souvent sous forme de barre latérale. |
| `<main>` | Définit le contenu principal d’un document. |

## Éléments de structuration de texte et média
| Élément | Description |
|---|---|
| `<cite>` | Définit le titre d’une œuvre. |
| `<p>` | Définit un paragraphe. |
| `<source>` | Spécifie plusieurs ressources multimédias. Attributs : `src`, `type`, `media`. |
| `<hₙ>` | Définit un titre de niveau n (de 1 à 6). |
| `<hr>` | Définit une rupture thématique sous forme de ligne horizontale. |
| `<img>` | Intègre une image. Attributs : `src`, `alt`. |
| `<figure>` | Spécifie un conteneur autonome qui peut contenir divers éléments. |
| `<figcaption>` | Définit une légende pour un élément `<figure>`. |
| `<audio>` | Intègre du contenu sonore. Attributs : `controls`, `src`. |
| `<video>` | Intègre du contenu vidéo. Attributs : `controls`, `src`. |
| `<a>` | Définit un lien hypertexte via l’attribut `href`. Attributs : `href`, `target`. |
| `<br>` | Définit un retour à la ligne. |
| `<address>` | Définit les coordonnées de l’auteur ou du propriétaire d’un document ou article. |
| `<output>` | Élément de sortie. |
| `<mark>` | Définit le texte à marquer ou à mettre en surbrillance. |
| `<details>` | Spécifie des détails supplémentaires que l’utilisateur peut ouvrir et fermer. Attribut : `open`. |
| `<summary>` | Définit un en-tête visible pour l’élément `<details>`. |

## Conteneurs
| Élément | Description |
|---|---|
| `<span>` | Regroupe des éléments dans un bloc de contenu. |
| `<div>` | Regroupe plusieurs éléments HTML de type bloc. |
| `<iframe>` | Définit un cadre en ligne. Attributs : `src`, `name`. |

## Listes
| Élément | Description |
|---|---|
| `<ul>` | Définit une liste à puces. |
| `<ol>` | Définit une liste ordonnée. Attributs : `reversed`, `type`, `start`. |
| `<li>` | Définit un élément dans une liste. |

## Tableau
| Élément | Description |
|---|---|
| `<table>` | Définit un tableau. |
| `<thead>` | Définit l’en-tête d’un tableau. |
| `<tbody>` | Définit le corps d’un tableau. |
| `<tfoot>` | Définit le pied d’un tableau. |
| `<caption>` | Définit une légende de tableau. |
| `<tr>` | Définit une ligne dans un tableau. |
| `<th>` | Définit une cellule d’en-tête. |
| `<td>` | Définit une cellule. |

## Évènements
| Évènement | Déclenchement |
|---|---|
| `onblur` | Lorsque l’élément perd le focus. |
| `onclick` | Lors d’un clic sur l’élément. |
| `onfocus` | Lorsque l’élément obtient le focus. |
| `oninput` | Dès que la valeur d’un élément change. |
| `onload` | Lorsque la page est complètement chargée. |
| `onmouseover` | Lorsque le pointeur survole l’élément. |
| `onmouseout` | Lorsque le pointeur quitte l’élément. |
| `onplay` | Lorsque la lecture audio/vidéo commence. |
| `onpause` | Lorsqu’un élément audio/vidéo est mis en pause. |
| `onsubmit` | Lorsqu’un formulaire est soumis. |
| `onchange` | Lorsque la valeur d’un élément est modifiée. |
| `onkeydown` | Lorsqu’une touche du clavier est pressée. |
| `onkeyup` | Lorsqu’une touche est relâchée. |

## Attributs globaux
| Attribut | Description |
|---|---|
| `class` | Spécifie un nom de classe pour un élément. |
| `hidden` | Renseigne la visibilité d’un élément. |
| `id` | Spécifie un identifiant unique pour un élément HTML. |
| `lang` | Spécifie la langue du contenu de l’élément. |
| `style` | Spécifie un style en ligne. |
| `title` | Spécifie des informations supplémentaires sur un élément. |

## Éléments de formulaire
| Élément / type | Description et attributs |
|---|---|
| `<form>` | Crée un formulaire HTML. Attributs : `action`, `method` (`get`, `post`), `target` (`_self`, `_blank`, `_parent`, `_top`, `iframeName`). |
| `<fieldset>` | Regroupe des éléments liés dans un formulaire. |
| `<legend>` | Définit une légende pour `<fieldset>`. |
| `<label>` | Définit un libellé pour un élément graphique. |
| `<input>` | Définit un champ de saisie. Types et attributs détaillés ci-dessous. |
| `button`, `reset`, `submit` | Attributs génériques : `name`, `value`, `disabled`. |
| `text`, `email`, `tel` | Attributs : `name`, `value`, `placeholder`, `readonly`, `required`, `disabled`, `list`. |
| `password` | Attributs : `name`, `value`, `placeholder`, `readonly`, `required`, `disabled`. |
| `number`, `range` | Attributs : `name`, `value`, `readonly`, `required`, `disabled`, `min`, `max`. |
| `date`, `time` | Attributs : `name`, `value`, `required`, `disabled`, `min`, `max`. |
| `checkbox`, `radio` | Attributs : `name`, `value`, `required`, `disabled`, `checked`. |
| `<textarea>` | Zone de saisie de texte. Attributs : `name`, `cols`, `rows`, `readonly`, `required`, `disabled`, `placeholder`, `maxlength`. |
| `<select>` | Définit une liste déroulante. |
| `<datalist>` | Spécifie une liste d’options prédéfinies connectée à un `<input>`. |
| `<option>` | Définit une option dans une liste de sélection. Attribut : `selected`. |

# Annexe CSS3

## Sélecteurs
| Sélecteur | Description |
|---|---|
| `*` | Sélectionne tous les éléments. |
| `element` | Sélectionne tous les éléments de ce type. |
| `#id` | Cible un élément selon la valeur de son attribut `id`. |
| `.class` | Cible les éléments selon la valeur de leur attribut `class`. |
| `element[attr]` | Cible les éléments qui possèdent l’attribut `attr`. |
| `element[attr=valeur]` | Cible les éléments selon la valeur de l’attribut `attr`. |
| `element.class` | Cible les éléments de ce type selon leur classe. |
| `a:link` | Cible les liens non visités. |
| `a:visited` | Cible les liens visités. |
| `a:hover` | Cible l’élément lorsque l’utilisateur le survole. |
| `a:active` | Cible les liens activés. |

Pour grouper plusieurs sélecteurs dans une règle, les séparer par des virgules.

## Propriétés de mise en forme du texte
| Propriété | Description / valeurs mentionnées |
|---|---|
| `font-family` | Noms de polices possibles, par ordre de préférence. |
| `font-weight` | Graisse du texte : `bold`, `bolder`, `lighter`. |
| `font-style` | Style du texte, par exemple `italic`. |
| `font-size` | Taille de la police. |
| `font` | Super-propriété combinant `font-family`, `font-weight`, `font-style`, `font-size`. |
| `text-align` | Alignement : `left`, `center`, `right`, `justify`. |
| `text-shadow` | Définit une ombre au texte. |
| `text-transform` | Transformation : `uppercase`, `lowercase`, `capitalize`. |
| `color` | Couleur du texte. |

## Propriétés des listes
| Propriété | Description / valeurs mentionnées |
|---|---|
| `list-style-type` | Marqueur : `circle`, `square`, `upper-roman`, `lower-alpha`. |
| `list-style-position` | Position : `outside`, `inside`. |
| `list-style-image` | Image utilisée comme marqueur. |
| `list-style` | Super-propriété combinant les propriétés de liste ci-dessus. |

## Propriétés d’arrière-plan
| Propriété | Description / valeurs mentionnées |
|---|---|
| `background-color` | Couleur d’arrière-plan. |
| `background-image` | Image d’arrière-plan. |
| `background-repeat` | Répétition : `repeat`, `repeat-x`, `repeat-y`. |
| `background-size` | Taille de l’image d’arrière-plan. |
| `background` | Super-propriété combinant couleur, image, répétition et taille. |

## Transformation, images et tableaux
| Propriété | Description / valeurs mentionnées |
|---|---|
| `transform` | Transformation 2D ou 3D : `rotate()`, `skew()`, `scale()`, `translate()`. |
| `filter` | Filtres : `blur()`, `grayscale()`, `invert()`. |
| `table-layout` | Définit la disposition des cellules, lignes et colonnes d’un tableau. |
| `border-collapse` | Bordures fusionnées ou séparées : `collapse`, `separate`. |

## Propriétés des boîtes
| Propriété | Description / valeurs mentionnées |
|---|---|
| `width`, `height` | Largeur et hauteur d’un élément. |
| `position` | Positionnement : `absolute`, `fixed`, `relative`, `static`, `sticky`. |
| `float` | Flottement : `left`, `right`, `none`. |
| `padding` | Marge intérieure abrégée des quatre côtés. |
| `margin` | Marges d’un élément. |
| `box-shadow` | Ombre de la boîte. |
| `display` | Affichage : `inline`, `block`, `inline-block`. |
| `top`, `bottom`, `left`, `right` | Position d’un élément positionné. |
| `overflow` | Débordement : `visible`, `hidden`, `clip`, `scroll`, `auto`. |
| `opacity` | Niveau de transparence. |

## Propriétés des bordures
| Propriété | Description / valeurs mentionnées |
|---|---|
| `border-color` | Couleur des bordures. |
| `border-style` | Style des bordures. |
| `border-radius` | Rayon des coins arrondis. |
| `border-width` | Largeur : `medium`, `thin`, `thick` ou valeur en px. |
| `border` | Super-propriété combinant couleur, style, largeur et rayon. |

## Transition et animation
| Propriété / règle | Description |
|---|---|
| `transition-delay` | Délai avant le début de la transition. |
| `transition-duration` | Durée de la transition. |
| `transition-property` | Propriétés CSS concernées par la transition. |
| `transition` | Super-propriété combinant les propriétés de transition ci-dessus. |
| `@keyframes` | Spécifie les états clés de l’animation. |
| `animation-name` | Nom de l’animation. |
| `animation-delay` | Délai avant le début de l’animation. |
| `animation-duration` | Durée de l’animation. |
| `animation-iteration-count` | Nombre de répétitions. |
| `animation-direction` | Direction de l’animation. |
| `animation` | Super-propriété combinant nom, durée, délai, répétitions et direction. |

**Restriction indiquée dans le document :** pour exprimer les dimensions, se limiter aux unités pixel (`px`) et pourcentage (`%`).

# Annexe JavaScript

## Opérateurs
| Catégorie | Opérateur | Signification |
|---|---|---|
| Logique | `&&`, `||`, `!` | ET, OU, NON. |
| Comparaison | `==`, `!=`, `>`, `>=`, `<`, `<=` | Égal, différent, supérieur, supérieur ou égal, inférieur, inférieur ou égal. |
| Arithmétique | `+`, `-`, `*`, `/`, `%` | Addition, soustraction, multiplication, division, reste de la division euclidienne. |

## Entrées et sorties
| Méthode | Rôle |
|---|---|
| `alert()` | Affiche un message dans une boîte de dialogue. |
| `document.write()` | Affiche directement dans le document HTML. |
| `prompt()` | Affiche une boîte de dialogue avec une zone de saisie. |

Pour afficher ou modifier un contenu dynamique, le document indique l’utilisation de la propriété `innerHTML` d’un élément HTML.

## Fonctions et conversions
| Fonction | Rôle |
|---|---|
| `isNaN(ch)` | Retourne `true` si `ch` n’est pas convertible en nombre, sinon `false`. |
| `Number(ch)` | Convertit une chaîne en nombre ; retourne `NaN` si la conversion est impossible. |
| `parseFloat(ch)` | Convertit une chaîne en réel. |
| `parseInt(ch[, b])` | Convertit une chaîne en entier exprimé dans la base `b`. |
| `String(a)` | Convertit la valeur `a` en chaîne. |

## Sélection d’éléments HTML
| Méthode | Rôle |
|---|---|
| `document.getElementById()` | Sélectionne un élément unique selon son identifiant. |
| `document.getElementsByName()` | Sélectionne tous les éléments ayant le même nom. |

## Objet Math
| Méthode | Rôle |
|---|---|
| `abs(x)` | Valeur absolue. |
| `sqrt(x)` | Racine carrée. |
| `round(x)` | Entier le plus proche. |
| `trunc(x)` | Troncature entière, sans partie décimale. |
| `random()` | Réel aléatoire dans l’intervalle `[0, 1[`. |

## Chaînes de caractères
| Méthode / propriété | Rôle |
|---|---|
| `+` | Opérateur de concaténation. |
| `ch.length` | Longueur de `ch`. |
| `ch.indexOf(ch1[, p])` | Position de la première occurrence de `ch1` dans `ch`, à partir de `p` ; `-1` si absent. |
| `ch.lastIndexOf(ch1[, p])` | Position de la dernière occurrence de `ch1` dans `ch`, à partir de `p`. |
| `ch.substring(d, f)` | Sous-chaîne de la position `d` à `f` (non incluse). |
| `ch.replace(ch1, ch2)` | Remplace la première occurrence de `ch1` par `ch2`. |
| `ch.toLowerCase()` | Convertit en minuscules. |
| `ch.toUpperCase()` | Convertit en majuscules. |
| `ch.trim()` | Supprime les espaces au début et à la fin. |
| `String.fromCharCode(num, ..., numN)` | Concatène les caractères correspondant aux codes passés en paramètres. |

`ch` est un objet String.

## Objet Date
| Méthode | Rôle |
|---|---|
| `new Date()` | Retourne la date courante. |
| `new Date(ch)` | Crée un objet Date à partir d’une chaîne représentant une date. |
| `d.getDate()` | Jour du mois (1 à 31). |
| `d.getMonth()` | Numéro du mois (le document indique 1 à 11). |
| `d.getFullYear()` | Année sur quatre chiffres. |
| `d.toString()` | Chaîne représentant la date `d`. |

`d` est un objet Date.

## Objet Array
| Élément | Rôle |
|---|---|
| `length` | Propriété représentant le nombre d’éléments d’un tableau. |

Pour créer un tableau, utiliser les littéraux de tableau `[]`.

## Modification d’éléments HTML
| Opération | Consigne du document |
|---|---|
| `element.attribut = valeur` | Modifie la valeur d’un attribut. Attributs autorisés : `value`, `checked`, `disabled`, `readonly`, `src`, `muted`. |
| `element.style.propriété = valeur` | Modifie le style. Propriétés autorisées : `color`, `background`, `border`, `font`, `width`, `height`. |
| `element.méthode()` | Effectue une action. Méthodes autorisées : `play()`, `pause()`. |
| `selectedIndex` | Pour un `<select>`, récupère l’indice de l’option sélectionnée. |

# Annexe PHP

## Types de données
| Type | Description |
|---|---|
| `int` | Entier. |
| `float` | Réel. |
| `string` | Chaîne de caractères. |
| `bool` | Booléen. |
| `array` | Tableau. |

## Transtypage
| Opérateur | Rôle |
|---|---|
| `(int)` | Convertit une variable en entier. |
| `(float)` | Convertit une variable en réel. |
| `(string)` | Convertit une variable en chaîne. |
| `(bool)` | Convertit une variable en booléen. |
| `(array)` | Convertit une variable en tableau. |

## Opérateurs
| Catégorie | Opérateur | Signification |
|---|---|---|
| Logique | `&&`, `||`, `!` | Et, ou, non. |
| Comparaison | `==`, `<>`, `<`, `<=`, `>`, `>=` | Égal, différent, inférieur, inférieur ou égal, supérieur, supérieur ou égal. |
| Arithmétique | `+`, `-`, `*`, `/`, `%` | Addition, soustraction, multiplication, division, modulo. |
| Autres | `=` | Affectation. |
| Autres | `.` | Concaténation. |

## Fonctions mathématiques
| Fonction | Rôle |
|---|---|
| `abs()` | Retourne la valeur absolue. |
| `sqrt()` | Retourne la racine carrée. |
| `round()` | Retourne la valeur arrondie. |
| `rand()` | Retourne un nombre aléatoire. |

## Fonctions sur les chaînes
| Fonction | Rôle |
|---|---|
| `chr()` | Retourne le caractère dont le code ASCII est passé en argument. |
| `ord()` | Retourne le code ASCII du premier caractère de l’argument. |
| `strlen()` | Retourne la longueur d’une chaîne. |
| `substr()` | Retourne une sous-chaîne. |
| `strpos()` | Position de la première occurrence du deuxième argument dans le premier. |
| `strcmp()` | Compare deux chaînes (résultat inférieur à 0, égal à 0 ou supérieur à 0). |
| `str_replace()` | Remplace toutes les occurrences d’un motif par un autre dans une chaîne. |
| `strtolower()` | Convertit en minuscules. |
| `strtoupper()` | Convertit en majuscules. |
| `trim()` | Supprime les espaces au début et à la fin d’une chaîne. |

## Fonctions de date et heure
| Fonction | Rôle |
|---|---|
| `checkdate()` | Vérifie la validité d’une date. |
| `date()` | Formate une date et la retourne sous forme de chaîne. |
| `time()` | Retourne l’heure actuelle en nombre de secondes. |
| `strtotime()` | Transforme une chaîne contenant une date en timestamp. |

Timestamp : nombre de secondes écoulées entre une date donnée et le 1er janvier 1970 à 00:00:00.

## Tableaux et structures de langage
| Élément | Rôle |
|---|---|
| `array()` | Crée un tableau à partir d’une liste de valeurs. |
| `count()` | Retourne le nombre d’éléments d’un tableau. |
| `echo` | Affiche une ou plusieurs expressions. |

## Fonctions MySQLi
| Fonction | Rôle |
|---|---|
| `mysqli_connect()` | Établit une connexion à une base de données MySQL. |
| `mysqli_query()` | Envoie une requête SQL à la base de données. |
| `mysqli_close()` | Ferme la connexion à la base de données. |
| `mysqli_fetch_array()` | Retourne une ligne de résultat sous forme de tableau associatif et numérique. |
| `mysqli_fetch_row()` | Retourne une ligne de résultat sous forme de tableau indexé numériquement. |
| `mysqli_num_rows()` | Retourne le nombre de lignes dans un résultat. |
| `mysqli_affected_rows()` | Retourne le nombre de lignes affectées par la dernière requête SQL exécutée. |
| `mysqli_error()` | Retourne le message d’erreur de la dernière requête SQL exécutée. |

Utiliser les fonctions de l’extension MySQLi dans son interface procédurale.

## Variables superglobales
| Variable | Rôle |
|---|---|
| `$_GET` | Tableau associatif des valeurs transmises au script via les paramètres d’URL. |
| `$_POST` | Tableau associatif des valeurs transmises via HTTP avec la méthode POST. |

## Fonctions diverses
| Fonction | Rôle |
|---|---|
| `die()` | Affiche un message et termine le script courant. |
| `isset()` | Vérifie si une variable est définie. |
| `require()` | Inclut et exécute le fichier spécifié en argument. |

# Annexe SQL

## Types de données
| Type | Description |
|---|---|
| `INT` | Entier. |
| `DECIMAL` | Réel. |
| `CHAR` | Chaîne de caractères de longueur fixe. |
| `VARCHAR` | Chaîne de longueur variable dont la longueur maximale est fixée. |
| `TEXT` | Chaîne de caractères de longueur variable. |
| `DATE` | Date. |
| `TIME` | Temps. |
| `DATETIME` | Date et heure. |

## Opérateurs de comparaison
| Opérateur | Signification |
|---|---|
| `=` | Égal à. |
| `<>` | Différent de. |
| `>` | Supérieur à. |
| `<` | Inférieur à. |
| `>=` | Supérieur ou égal à. |
| `<=` | Inférieur ou égal à. |
| `IN` | Dans. |
| `BETWEEN` | Entre deux valeurs d’un intervalle. |
| `LIKE` | Recherche de motif ou valeur. |
| `IS` | Filtre notamment les résultats contenant la valeur `NULL`. |

## Opérateurs logiques
| Opérateur | Signification |
|---|---|
| `AND` | ET. |
| `OR` | OU. |
| `NOT` | NON. |

## Fonctions de date
| Fonction | Rôle |
|---|---|
| `DATE()` | Extrait une date d’une chaîne contenant une valeur au format DATE ou DATETIME. |
| `DAY()` | Retourne le jour. |
| `MONTH()` | Retourne le mois. |
| `YEAR()` | Retourne l’année. |
| `NOW()` | Retourne la date et l’heure courantes. |
| `ADDATE()` | Ajoute un nombre de jours ou un intervalle de temps à une date. |
| `DATEDIFF()` | Retourne la différence entre deux dates en jours. |

## Fonctions d’agrégation
| Fonction | Rôle |
|---|---|
| `AVG()` | Retourne la moyenne. |
| `COUNT()` | Retourne le nombre d’enregistrements. |
| `MAX()` | Retourne le maximum. |
| `MIN()` | Retourne le minimum. |
| `SUM()` | Retourne la somme. |

## Contraintes d’intégrité
| Contrainte | Rôle |
|---|---|
| `NOT NULL` | Interdit une valeur nulle. |
| `DEFAULT` | Attribue une valeur par défaut. |
| `CHECK` | Impose une condition aux valeurs de la colonne. |
| `PRIMARY KEY` | Définit une clé primaire. |
| `UNIQUE` | Spécifie l’unicité des valeurs d’une colonne. |
| `FOREIGN KEY` | Définit une clé étrangère. |
| `REFERENCES` | Référence une clé primaire d’une autre table. |
| `ON UPDATE CASCADE` | Met à jour la clé étrangère lors de la mise à jour de la clé primaire. |
| `ON DELETE CASCADE` | Supprime automatiquement les enregistrements de la table fille liés à l’enregistrement supprimé de la table mère. |

## Définition des données (DDL)
| Instruction | Rôle |
|---|---|
| `CREATE DATABASE nom` | Crée une base de données. |
| `DROP DATABASE nom` | Supprime une base de données. |
| `CREATE TABLE table1 (colonne1 type [contrainte], colonne2 type [contrainte], ... [[CONSTRAINT] [nom] [contrainte], ...])` | Crée une table. |
| `ALTER TABLE table1 ADD colonne type [contrainte]` | Ajoute une colonne. |
| `ALTER TABLE table1 DROP colonne` | Supprime une colonne. |
| `ALTER TABLE table1 ALTER colonne type` | Modifie le type d’une colonne ; `MODIFY` peut être utilisé à la place de `ALTER`. |
| `ALTER TABLE table1 RENAME nom1 TO nom2` | Modifie le nom d’une colonne ; `CHANGE` peut être utilisé à la place de `RENAME`. |
| `ALTER TABLE table1 ADD CONSTRAINT [nom] contrainte` | Ajoute une contrainte sur une colonne. |
| `ALTER TABLE table1 DROP CONSTRAINT nom` | Supprime une contrainte. |
| `ALTER TABLE table1 ENABLE/DISABLE CONSTRAINT nom` | Active ou désactive une contrainte. |
| `DROP TABLE table1` | Supprime une table. |

## Manipulation des données (DML)
| Instruction | Rôle |
|---|---|
| `SELECT [DISTINCT] expression [, col, ... ou *] [[AS] alias] FROM table1 [[AS] alias] [, table2, ...] [WHERE condition] [GROUP BY critère] [HAVING condition] [ORDER BY expression [ASC/DESC]]` | Spécifie les colonnes, tables, conditions, regroupements, filtres et tri du résultat. |
| `INSERT INTO table [[liste colonnes]] VALUES (liste valeurs)` | Insère des données dans une table. |
| `UPDATE table1 SET colonne = expression [WHERE condition]` | Modifie les valeurs d’une colonne. |
| `DELETE FROM table1 [WHERE condition]` | Supprime des enregistrements d’une table. |
