# Correction Sujets BAC TIC (2008–2020) — Section Sciences de l'informatique

Ce dépôt regroupe les **27 épreuves pratiques du Baccalauréat tunisien TIC (2008–2020)**, leurs énoncés convertis en Markdown et leurs solutions exécutables sous XAMPP.

## Prérequis & Lancement

1. Placer le dossier `BACTIC` dans `htdocs/` de XAMPP (ex. `C:\xampp-school2\htdocs\BACTIC`).
2. Démarrer **Apache** et **MySQL** depuis le panneau de contrôle XAMPP.
3. Ouvrir [http://localhost/BACTIC/](http://localhost/BACTIC/) dans un navigateur.

> **Notes techniques :**
> - La fonction `mysql_set_charset('utf8')` est supportée depuis PHP 5.2.3 ; les solutions utilisent toutes l'interface procédurale `mysqli_*` avec `mysqli_set_charset(..., 'utf8mb4')` pour une compatibilité PHP 8+.
> - Les animations Flash (`.swf`) sont lues automatiquement via [Ruffle](ruffle/) sans plugin navigateur.

## Structure du projet

- `index.php` : tableau de bord principal permettant de :
  - parcourir et filtrer les **27 épreuves** (par année, technologie *PHP/MySQL*, *JS uniquement*, *Flash*, ou statut de la base) ;
  - consulter des **indications de données de test** sur chaque carte ;
  - **installer**, **réinstaller** ou **désinstaller** chaque base de données MySQL individuellement ou en lot (*Tout installer / Tout désinstaller*).
- `enonce.php` : lecteur Markdown intégré (propulsé par `lib/Parsedown.php`) avec :
  - rendu des tableaux, listes, blocs de code ASCII et clés primaires soulignées (`<u>`) ;
  - navigation **Précédent / Suivant**, sélecteur d'énoncé, lien **Ouvrir la solution**, lien **Markdown brut** et impression (`@media print`).
- `Enonces/` : les 27 énoncés au format Markdown (`TIC2008_08h.md` à `TIC2020.md`) ainsi que [aides_pedagogiques_annexes.md](Enonces/aides_pedagogiques_annexes.md) (2024–2025) et [annexes_p_dagogiques_2026.md](Enonces/annexes_p_dagogiques_2026.md) (2026).
- `TIC2008_2020.pdf` : archive PDF originale des sujets scannés (101 pages).
- `TIC*/` : dossiers de solutions complets (HTML, CSS, JS, PHP, SQL et animations Flash le cas échéant).

## Liste des sessions (27 épreuves, 23 bases SQL)

| Année | Sessions (énoncés) | Bases de données |
| --- | --- | --- |
| 2008 | [TIC2008_08h](Enonces/TIC2008_08h.md) *(sans BD)*, [TIC2008_11h](Enonces/TIC2008_11h.md), [TIC2008_14h](Enonces/TIC2008_14h.md) | `tic2008_11h`, `tic2008_14h` |
| 2009 | [TIC2009_08h](Enonces/TIC2009_08h.md), [TIC2009_11h](Enonces/TIC2009_11h.md), [TIC2009_14h](Enonces/TIC2009_14h.md) | `tic2009_08h`, `tic2009_11h`, `tic2009_14h` |
| 2010 | [TIC2010_08h](Enonces/TIC2010_08h.md), [TIC2010_11h](Enonces/TIC2010_11h.md), [TIC2010_14h](Enonces/TIC2010_14h.md) | `tic2010_08h`, `tic2010_11h`, `tic2010_14h` |
| 2011 | [TIC2011_08h](Enonces/TIC2011_08h.md), [TIC2011_11h](Enonces/TIC2011_11h.md), [TIC2011_14h](Enonces/TIC2011_14h.md) | *(HTML/JS/Flash uniquement)* |
| 2012 | [TIC2012_08h](Enonces/TIC2012_08h.md), [TIC2012_11h](Enonces/TIC2012_11h.md), [TIC2012_14h](Enonces/TIC2012_14h.md) | `tic2012_08h`, `tic2012_11h`, `tic2012_14h` |
| 2013 | [TIC2013_08h](Enonces/TIC2013_08h.md), [TIC2013_10h](Enonces/TIC2013_10h.md), [TIC2013_14h](Enonces/TIC2013_14h.md) | `bd_8h_2013`, `bd_10h_2013`, `bd_14h_2013` |
| 2014 | [TIC2014_08h](Enonces/TIC2014_08h.md), [TIC2014_10h](Enonces/TIC2014_10h.md), [TIC2014_14h](Enonces/TIC2014_14h.md) | `tic2014_08h`, `tic2014_10h`, `tic2014_14h` |
| 2015 | [TIC2015](Enonces/TIC2015.md) | `bd_2015` |
| 2016 | [TIC2016](Enonces/TIC2016.md) | `tic2016` |
| 2017 | [TIC2017](Enonces/TIC2017.md) | `bd_tic_2017` |
| 2018 | [TIC2018](Enonces/TIC2018.md) | `tic_2018` |
| 2019 | [TIC2019](Enonces/TIC2019.md) | `bd2019` |
| 2020 | [TIC2020](Enonces/TIC2020.md) | `tic2020` |
