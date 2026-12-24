# Correction Sujets BAC TIC / STI (2008–2026) — Section Sciences de l'informatique

Ce dépôt regroupe les **38 épreuves pratiques du Baccalauréat tunisien (2008–2026)** — matière nommée **TIC** jusqu'en 2021, puis **STI** (*Systèmes et Technologies de l'Informatique*) à partir de 2022 — **toutes corrigées et exécutables sous XAMPP** (**34 bases SQL**) :
- **28 épreuves TIC (2008–2021)** : énoncés Markdown/SVG, solutions complètes et **24 bases SQL**.
- **10 épreuves STI (2022–2026)** : énoncés Markdown/SVG, solutions complètes, **10 bases SQL**, PDF originaux et archives de ressources ([Sujets/](Sujets/)).

## Prérequis & Lancement

1. Placer le dossier `BACTIC` dans `htdocs/` de XAMPP (ex. `C:\xampp-school2\htdocs\BACTIC`).
2. Démarrer **Apache** et **MySQL** depuis le panneau de contrôle XAMPP.
3. Ouvrir [http://localhost/BACTIC/](http://localhost/BACTIC/) dans un navigateur.

> **Notes techniques :**
> - La fonction `mysql_set_charset('utf8')` est supportée depuis PHP 5.2.3 ; les solutions utilisent toutes l'interface procédurale `mysqli_*` avec `mysqli_set_charset(..., 'utf8mb4')` pour une compatibilité PHP 8+.
> - Les corrigés omettent `htmlspecialchars`, `mysqli_fetch_assoc`, `number_format` et `mysqli_real_escape_string`, fonctions hors programme. Les exemples interpolent donc parfois directement les saisies dans SQL et n'échappent pas systématiquement les sorties HTML : ils sont pédagogiques et ne doivent pas être réutilisés tels quels en production.
> - Les animations Flash (`.swf`) sont lues automatiquement via [Ruffle](ruffle/) sans plugin navigateur.

## Structure du projet

- [index.php](index.php) : tableau de bord principal permettant de :
  - parcourir et filtrer les **38 épreuves** (par année, technologie *PHP/MySQL*, *JS uniquement*, *Flash*, ou statut de la base) ;
  - ouvrir les **38 solutions**, les énoncés Markdown/SVG, les PDF et les archives ressources ([Sujets/](Sujets/)) ;
  - consulter des **indications de données de test** sur chaque carte avec BD ;
  - **installer**, **réinstaller** ou **désinstaller** les **34 bases de données MySQL** individuellement ou en lot (*Tout installer / Tout désinstaller*).
- [enonce.php](enonce.php) : lecteur Markdown intégré (propulsé par [lib/Parsedown.php](lib/Parsedown.php)) avec :
  - rendu des tableaux, listes, **aperçus graphiques SVG des formulaires** ([Enonces/images/](Enonces/images/)), blocs de code ASCII et clés primaires soulignées (`<u>`) ;
  - navigation **Précédent / Suivant**, sélecteur d'énoncé, lien **Ouvrir la solution**, lien **Markdown brut** et impression (`@media print`).
- [Enonces/](Enonces/) : les **38 énoncés** au format Markdown (`TIC2008_08h.md` à `TIC2020.md` et `TIC2021_8h30.md` à `STI2026_rattrapage.md`), les **126 aperçus SVG** ([Enonces/images/](Enonces/images/)), ainsi que [aides_pedagogiques_annexes.md](Enonces/aides_pedagogiques_annexes.md) (2024–2025) et [annexes_p_dagogiques_2026.md](Enonces/annexes_p_dagogiques_2026.md) (2026).
- [TIC2008_2020.pdf](TIC2008_2020.pdf) : archive PDF originale des sujets scannés TIC 2008–2020 (101 pages).
- [Sujets/](Sujets/) : PDF originaux et archives de ressources (`.rar` / `.zip`) des épreuves TIC 2021 et STI 2022–2026 (les mots de passe des archives protégées figurent dans les énoncés correspondants).
- `TIC*/` et `STI*/` : les **38 dossiers de solutions complets** (HTML, CSS, JS, PHP, SQL et animations Flash le cas échéant).

## Liste des sessions TIC (2008–2021 — 28 épreuves, 24 bases SQL)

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
| 2021 | [TIC2021_8h30](Enonces/TIC2021_8h30.md) *([PDF](Sujets/sti-8h30-2021.pdf))* | `tic2021_8h30` |

## Liste des sessions STI (2022–2026 — 10 épreuves, 10 bases SQL)

| Année | Sessions (énoncés) | Bases de données | PDF originaux (`Sujets/`) | Archives ressources (`Sujets/`) |
| --- | --- | --- | --- | --- |
| 2022 | [STI2022_8h30](Enonces/STI2022_8h30.md) | `sti2022_8h30` | [sti-8h30-2022.pdf](Sujets/sti-8h30-2022.pdf) | — |
| 2023 | [STI2023_8h30](Enonces/STI2023_8h30.md), [STI2023_rattrapage](Enonces/STI2023_rattrapage.md) | `sti2023_8h30`, `sti2023_rattrapage` | [sti-8h30-2023.pdf](Sujets/sti-8h30-2023.pdf), [sti-rattrapage-2023.pdf](Sujets/sti-rattrapage-2023.pdf) | [sti-8h30-2023.rar](Sujets/sti-8h30-2023.rar), [sti-rattrapage-2023.rar](Sujets/sti-rattrapage-2023.rar) |
| 2024 | [STI2024_8h30](Enonces/STI2024_8h30.md), [STI2024_rattrapage](Enonces/STI2024_rattrapage.md) | `sti2024_8h30`, `sti2024_rattrapage` | [sti-8h30-2024.pdf](Sujets/sti-8h30-2024.pdf), [sti-rattrapage-2024.pdf](Sujets/sti-rattrapage-2024.pdf) | [sti-8h30-2024.rar](Sujets/sti-8h30-2024.rar), [sti-rattrapage-2024.zip](Sujets/sti-rattrapage-2024.zip) |
| 2025 | [STI2025_8h30](Enonces/STI2025_8h30.md), [STI2025_rattrapage](Enonces/STI2025_rattrapage.md) | `sti2025_8h30`, `sti2025_rattrapage` | [sti-8h30-2025.pdf](Sujets/sti-8h30-2025.pdf), [sti-rattrapage-2025.pdf](Sujets/sti-rattrapage-2025.pdf) | [sti-8h30-2025.rar](Sujets/sti-8h30-2025.rar), [Sti-rattrapage-2025.rar](Sujets/Sti-rattrapage-2025.rar) |
| 2026 | [STI2026_8h30](Enonces/STI2026_8h30.md), [STI2026_11h30](Enonces/STI2026_11h30.md), [STI2026_rattrapage](Enonces/STI2026_rattrapage.md) | `sti2026_8h30`, `sti2026_11h30`, `sti2026_rattrapage` | [sti-8h30-2026.pdf](Sujets/sti-8h30-2026.pdf), [sti-11h30-2026.pdf](Sujets/sti-11h30-2026.pdf), [Sti-rattrapage-2026.pdf](Sujets/Sti-rattrapage-2026.pdf) | [sti-8h30-2026.rar](Sujets/sti-8h30-2026.rar), [sti-11h30-2026.rar](Sujets/sti-11h30-2026.rar), [Sti-rattrapage-2026.rar](Sujets/Sti-rattrapage-2026.rar) |
