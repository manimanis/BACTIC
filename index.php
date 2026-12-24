<?php
declare(strict_types=1);

session_start();

// Configuration MySQL (XAMPP par défaut)
const DB_HOST = '127.0.0.1';
const DB_USER = 'root';
const DB_PASS = '';

// Jeton CSRF simple
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$csrfToken = $_SESSION['csrf_token'];

// Catalogue complet des 27 épreuves BAC TIC (2008–2020)
$epreuves = [
    [
        'id' => 'TIC2008_08h',
        'year' => '2008',
        'session' => '19 mai 2008 — 8h30',
        'title' => 'Tourisme en Tunisie',
        'summary' => 'Site web statique présentant les activités touristiques en Tunisie : accueil, informations, livre d\'or et animation Flash.',
        'folder' => 'TIC2008_08h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2008_08h.md',
        'db' => null,
        'sql' => null,
        'has_flash' => true,
        'test_data' => null,
    ],
    [
        'id' => 'TIC2008_11h',
        'year' => '2008',
        'session' => '19 mai 2008 — 11h00',
        'title' => 'Vente de produits informatiques (Info2008)',
        'summary' => 'Site de commande en ligne pour Info2008 avec validation JavaScript, animation Flash et génération de facture en PHP/MySQL.',
        'folder' => 'TIC2008_11h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2008_11h.md',
        'db' => 'tic2008_11h',
        'sql' => 'TIC2008_11h.sql',
        'has_flash' => true,
        'test_data' => 'Choisir un article dans la liste et une quantité > 0',
    ],
    [
        'id' => 'TIC2008_14h',
        'year' => '2008',
        'session' => '19 mai 2008 — 14h30',
        'title' => 'Exercices d\'algorithmique et de programmation',
        'summary' => 'Consultation en ligne d\'exercices et de leurs solutions enregistrés en base de données, avec bandeau animé Flash.',
        'folder' => 'TIC2008_14h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2008_14h.md',
        'db' => 'tic2008_14h',
        'sql' => 'TIC2008_14h.sql',
        'has_flash' => true,
        'test_data' => 'Exercices ex1 / ex2 disponibles dans la liste',
    ],
    [
        'id' => 'TIC2009_08h',
        'year' => '2009',
        'session' => '18 mai 2009 — 8h30',
        'title' => 'Test d\'algorithmique en ligne',
        'summary' => 'Inscription d\'un élève et passage d\'un QCM d\'évaluation en algorithmique avec enregistrement de la note dans MySQL.',
        'folder' => 'TIC2009_08h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2009_08h.md',
        'db' => 'tic2009_08h',
        'sql' => 'tic2009_08h.sql',
        'has_flash' => true,
        'test_data' => 'Saisir un CIN à 8 chiffres (ex. 09876543) et répondre au test',
    ],
    [
        'id' => 'TIC2009_11h',
        'year' => '2009',
        'session' => '18 mai 2009 — 11h00',
        'title' => 'Portail de recrutement et de candidatures',
        'summary' => 'Inscription de candidats et recherche multicritère pour les employeurs souhaitant recruter des profils enregistrés.',
        'folder' => 'TIC2009_11h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2009_11h.md',
        'db' => 'tic2009_11h',
        'sql' => 'tic2009_11h.sql',
        'has_flash' => true,
        'test_data' => 'Tél. 8 chiffres pour inscription ; recherche par diplôme/spécialité',
    ],
    [
        'id' => 'TIC2009_14h',
        'year' => '2009',
        'session' => '18 mai 2009 — 14h30',
        'title' => 'Location de voitures',
        'summary' => 'Formulaire de location de véhicules avec contrôles JavaScript, enregistrement en base et affichage de la liste des locations.',
        'folder' => 'TIC2009_14h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2009_14h.md',
        'db' => 'tic2009_14h',
        'sql' => 'tic2009_14h.sql',
        'has_flash' => true,
        'test_data' => 'Matricule type 129TU3998 ; CIN 8 chiffres',
    ],
    [
        'id' => 'TIC2010_08h',
        'year' => '2010',
        'session' => '24 mai 2010 — 8h30',
        'title' => 'Paiement bancaire à distance',
        'summary' => 'Service bancaire en ligne permettant aux adhérents d\'effectuer des transactions et de consulter leur historique.',
        'folder' => 'TIC2010_08h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2010_08h.md',
        'db' => 'tic2010_08h',
        'sql' => 'tic2010_08h.sql',
        'has_flash' => true,
        'test_data' => 'Compte 00000000000000000001 / mot de passe 11111111',
    ],
    [
        'id' => 'TIC2010_11h',
        'year' => '2010',
        'session' => '24 mai 2010 — 11h00',
        'title' => 'Services CNAM (assurance maladie)',
        'summary' => 'Site dynamique pour les assurés de la CNAM : inscription, saisie des soins effectués et consultation des remboursements.',
        'folder' => 'TIC2010_11h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2010_11h.md',
        'db' => 'tic2010_11h',
        'sql' => 'TIC2010_11h.sql',
        'has_flash' => false,
        'test_data' => 'Tester inscription (CIN 8 chiffres début 0/1) puis saisie de soin',
    ],
    [
        'id' => 'TIC2010_14h',
        'year' => '2010',
        'session' => '24 mai 2010 — 14h30',
        'title' => 'Bibliothèque de lycée',
        'summary' => 'Gestion d\'une bibliothèque scolaire : ajout de livres au stock, enregistrement des emprunts et statistiques.',
        'folder' => 'TIC2010_14h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2010_14h.md',
        'db' => 'tic2010_14h',
        'sql' => 'tic2010_14h.sql',
        'has_flash' => true,
        'test_data' => 'Numéro livre : 1 lettre maj. + 4 chiffres (ex. A1234)',
    ],
    [
        'id' => 'TIC2011_08h',
        'year' => '2011',
        'session' => '23 mai 2011 — 8h30',
        'title' => 'Somme des diviseurs et nombres amis',
        'summary' => 'Application arithmétique HTML/JS/Flash permettant de calculer la somme des diviseurs et de tester si deux entiers sont amis.',
        'folder' => 'TIC2011_08h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2011_08h.md',
        'db' => null,
        'sql' => null,
        'has_flash' => true,
        'test_data' => null,
    ],
    [
        'id' => 'TIC2011_11h',
        'year' => '2011',
        'session' => '23 mai 2011 — 11h00',
        'title' => 'PPCM et primalité de deux entiers',
        'summary' => 'Application arithmétique HTML/JS/Flash calculant le PPCM et vérifiant si deux entiers sont premiers entre eux.',
        'folder' => 'TIC2011_11h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2011_11h.md',
        'db' => null,
        'sql' => null,
        'has_flash' => true,
        'test_data' => null,
    ],
    [
        'id' => 'TIC2011_14h',
        'year' => '2011',
        'session' => '23 mai 2011 — 14h30',
        'title' => 'Décomposition en facteurs premiers',
        'summary' => 'Application arithmétique HTML/JS/Flash pour décomposer un entier en facteurs premiers et lister les nombres premiers.',
        'folder' => 'TIC2011_14h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2011_14h.md',
        'db' => null,
        'sql' => null,
        'has_flash' => true,
        'test_data' => null,
    ],
    [
        'id' => 'TIC2012_08h',
        'year' => '2012',
        'session' => '21 mai 2012 — 8h30',
        'title' => 'Vote scolaire inter-établissements',
        'summary' => 'Inscription des électeurs, saisie des votes des élèves et affichage des résultats du scrutin.',
        'folder' => 'TIC2012_08h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2012_08h.md',
        'db' => 'tic2012_08h',
        'sql' => 'TIC2012_08h.sql',
        'has_flash' => true,
        'test_data' => 'Inscrire un élève puis voter et consulter les résultats',
    ],
    [
        'id' => 'TIC2012_11h',
        'year' => '2012',
        'session' => '21 mai 2012 — 11h00',
        'title' => 'Gestion des réclamations FAI',
        'summary' => 'Ajout et traitement des réclamations téléphoniques déclarées par les abonnés d\'un fournisseur d\'accès Internet.',
        'folder' => 'TIC2012_11h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2012_11h.md',
        'db' => 'tic2012_11h',
        'sql' => 'tic2012_11h.sql',
        'has_flash' => false,
        'test_data' => 'Tél. 71222222 (ajout) · 72343434 (traitement en attente)',
    ],
    [
        'id' => 'TIC2012_14h',
        'year' => '2012',
        'session' => '21 mai 2012 — 14h30',
        'title' => 'Forum de discussion',
        'summary' => 'Création, consultation et suppression de sujets/messages dans un forum de discussion en PHP/MySQL.',
        'folder' => 'TIC2012_14h',
        'entry' => 'index.htm',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2012_14h.md',
        'db' => 'tic2012_14h',
        'sql' => 'tic2012_14h.sql',
        'has_flash' => false,
        'test_data' => 'Pseudo : Bahmed · Sujet existant dans la liste',
    ],
    [
        'id' => 'TIC2013_08h',
        'year' => '2013',
        'session' => '20 mai 2013 — 8h00',
        'title' => 'Gestion des notes et bulletins',
        'summary' => 'Saisie des notes des élèves, suivi d\'avancement et affichage du bulletin scolaire d\'un élève.',
        'folder' => 'TIC2013_08h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2013_08h.md',
        'db' => 'bd_8h_2013',
        'sql' => 'bd_8h_2013.sql',
        'has_flash' => true,
        'test_data' => 'Consulter l\'avancement ou saisir les notes d\'un élève existant',
    ],
    [
        'id' => 'TIC2013_10h',
        'year' => '2013',
        'session' => '20 mai 2013 — 10h30',
        'title' => 'Recherche d\'offres d\'emploi',
        'summary' => 'Site permettant aux demandeurs d\'emploi de rechercher, consulter, choisir et modifier leurs candidatures.',
        'folder' => 'TIC2013_10h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2013_10h.md',
        'db' => 'bd_10h_2013',
        'sql' => 'bd_10h_2013.sql',
        'has_flash' => true,
        'test_data' => 'Rechercher par ville/domaine puis modifier la ville d\'un demandeur',
    ],
    [
        'id' => 'TIC2013_14h',
        'year' => '2013',
        'session' => '20 mai 2013 — 14h00',
        'title' => 'Location d\'équipements de loisir',
        'summary' => 'Location et retour d\'équipements de loisir pour les clients d\'un hôtel, avec tableau de statistiques.',
        'folder' => 'TIC2013_14h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2013_14h.md',
        'db' => 'bd_14h_2013',
        'sql' => 'bd_14h_2013.sql',
        'has_flash' => true,
        'test_data' => 'Parachute corrigé (PCH01) · Tester location, retour et stats',
    ],
    [
        'id' => 'TIC2014_08h',
        'year' => '2014',
        'session' => '19 mai 2014 — 8h00',
        'title' => 'Cabinet médical',
        'summary' => 'Gestion simplifiée des patients et consultations d\'un cabinet médical (ajout, suivi et consultation).',
        'folder' => 'TIC2014_08h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2014_08h.md',
        'db' => 'tic2014_08h',
        'sql' => 'TIC2014_08h.sql',
        'has_flash' => false,
        'test_data' => 'Patients : 1001, 1002, 1003, 1004 (1001 & 1002 visibles au suivi du jour)',
    ],
    [
        'id' => 'TIC2014_10h',
        'year' => '2014',
        'session' => '19 mai 2014 — 10h30',
        'title' => 'Gestion des abonnements aux revues',
        'summary' => 'Ajout, modification et liste des abonnements aux revues publiées par une maison d\'édition.',
        'folder' => 'TIC2014_10h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2014_10h.md',
        'db' => 'tic2014_10h',
        'sql' => 'tic2014_10h.sql',
        'has_flash' => false,
        'test_data' => 'CIN 04545459 / revue Inf12 · CIN 12323237 / Spt01 (actif)',
    ],
    [
        'id' => 'TIC2014_14h',
        'year' => '2014',
        'session' => '19 mai 2014 — 14h00',
        'title' => 'Évaluation des logiciels',
        'summary' => 'Dépôt d\'avis d\'internautes sur des logiciels, consultation des notes moyennes et liste des évaluations.',
        'folder' => 'TIC2014_14h',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2014_14h.md',
        'db' => 'tic2014_14h',
        'sql' => 'tic2014_14h.sql',
        'has_flash' => false,
        'test_data' => 'Internaute P01000 / logiciel P015 (Delta Dev) · V001, B006, NP23',
    ],
    [
        'id' => 'TIC2015',
        'year' => '2015',
        'session' => '18 mai 2015 — 8h30',
        'title' => 'Gestion des vols (compagnie aérienne)',
        'summary' => 'Ajout de vols nationaux et affichage des statistiques de trafic pour une compagnie aérienne.',
        'folder' => 'TIC2015',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2015.md',
        'db' => 'bd_2015',
        'sql' => 'bd_2015.sql',
        'has_flash' => false,
        'test_data' => 'Pilote MM68 (MANI Mohamed) inclus dans les statistiques',
    ],
    [
        'id' => 'TIC2016',
        'year' => '2016',
        'session' => 'Session 2016',
        'title' => 'Spectacles théâtraux & animation Disques',
        'summary' => 'Animation Flash (disques sur trajectoire ovale) et site de programmation/consultation des spectacles théâtraux.',
        'folder' => 'TIC2016',
        'entry' => 'index.html',
        'extra_links' => [
            ['label' => 'Animation', 'path' => 'disques.html'],
        ],
        'enonce' => 'Enonces/TIC2016.md',
        'db' => 'tic2016',
        'sql' => 'tic2016.sql',
        'has_flash' => true,
        'test_data' => 'Choisir une pièce, une salle et une date valide (JJ MM AAAA)',
    ],
    [
        'id' => 'TIC2017',
        'year' => '2017',
        'session' => 'Session 2017',
        'title' => 'Vente aux enchères d\'antiquités',
        'summary' => 'Ajout d\'articles d\'antiquité aux enchères avec contrôles JavaScript et animation Flash.',
        'folder' => 'TIC2017',
        'entry' => 'ajout.html',
        'extra_links' => [
            ['label' => 'Animation', 'path' => 'animation.html'],
        ],
        'enonce' => 'Enonces/TIC2017.md',
        'db' => 'bd_tic_2017',
        'sql' => 'bd_tic_2017.sql',
        'has_flash' => true,
        'test_data' => 'Manuscrit corrigé (code 45) · CIN 8 chiffres + prix entier',
    ],
    [
        'id' => 'TIC2018',
        'year' => '2018',
        'session' => 'Session 2018',
        'title' => 'Évaluation des services hôteliers',
        'summary' => 'Formulaire d\'évaluation des hôtels (accueil, restauration, extras) avec enregistrement MySQL et animation Flash.',
        'folder' => 'TIC2018',
        'entry' => 'evaluation.html',
        'extra_links' => [
            ['label' => 'Animation', 'path' => 'Hotel.html'],
        ],
        'enonce' => 'Enonces/TIC2018.md',
        'db' => 'tic_2018',
        'sql' => 'tic_2018.sql',
        'has_flash' => true,
        'test_data' => 'Compter les majuscules du captcha (champ en lecture seule)',
    ],
    [
        'id' => 'TIC2019',
        'year' => '2019',
        'session' => 'Session 2019',
        'title' => 'Sondages mensuels & statistiques',
        'summary' => 'Authentification/inscription d\'un internaute pour participer aux sondages mensuels et consulter les résultats.',
        'folder' => 'TIC2019',
        'entry' => 'sondage.html',
        'extra_links' => [
            ['label' => 'Statistiques', 'path' => 'statistiques.html'],
        ],
        'enonce' => 'Enonces/TIC2019.md',
        'db' => 'bd2019',
        'sql' => 'bd2019.sql',
        'has_flash' => false,
        'test_data' => 'Participer avec un email valide + mot de passe sécurisé',
    ],
    [
        'id' => 'TIC2020',
        'year' => '2020',
        'session' => 'Session 2020',
        'title' => 'Pizzeria en ligne & barre de progression',
        'summary' => 'Inscription clients, commande de pizzas à domicile en PHP/MySQL et animation Flash de barre de chargement.',
        'folder' => 'TIC2020',
        'entry' => 'index.html',
        'extra_links' => [
            ['label' => 'Animation', 'path' => 'tic2020.html'],
        ],
        'enonce' => 'Enonces/TIC2020.md',
        'db' => 'tic2020',
        'sql' => 'tic2020.sql',
        'has_flash' => true,
        'test_data' => 'S\'inscrire (tél. 8 chiffres > 1) puis commander une quantité entière',
    ],
    [
        'id' => 'TIC2021_8h30',
        'year' => '2021',
        'session' => 'Session 2021 — 8h30',
        'title' => 'Données climatiques (stations météo)',
        'summary' => 'Saisie et consultation des mesures météorologiques (température, pluie) enregistrées par des stations.',
        'folder' => 'TIC2021_8h30',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/TIC2021_8h30.md',
        'pdf' => 'Sujets/sti-8h30-2021.pdf',
        'archive' => null,
        'db' => 'tic2021_8h30',
        'sql' => 'tic2021_8h30.sql',
        'has_flash' => false,
        'test_data' => 'Station 60715 (Carthage) · Ex. (60715, 2019, Hiver, 14.2, 95)',
    ],
    [
        'id' => 'STI2022_8h30',
        'year' => '2022',
        'session' => 'Session 2022 — 8h30',
        'title' => 'Évaluation de nouveaux modèles de voitures',
        'summary' => 'Enregistrement des testeurs et évaluation de modèles selon la sécurité, la conduite et le confort.',
        'folder' => 'STI2022_8h30',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2022_8h30.md',
        'pdf' => 'Sujets/sti-8h30-2022.pdf',
        'archive' => null,
        'db' => 'sti2022_8h30',
        'sql' => 'sti2022_8h30.sql',
        'has_flash' => false,
        'test_data' => 'Testeur 33/44444 (Zaghdane Olfa) · Modèle 15 (WALLYS IRIS)',
    ],
    [
        'id' => 'STI2023_8h30',
        'year' => '2023',
        'session' => 'Session 2023 — 8h30',
        'title' => 'Location d\'habits traditionnels',
        'summary' => 'Ajout et location de créations d\'habits traditionnels par catégorie, taille et durée.',
        'folder' => 'STI2023_8h30',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2023_8h30.md',
        'pdf' => 'Sujets/sti-8h30-2023.pdf',
        'archive' => 'Sujets/sti-8h30-2023.rar',
        'db' => 'sti2023_8h30',
        'sql' => 'traditionnel.sql',
        'has_flash' => false,
        'test_data' => 'Client 02222222 · Habit 1 (disponible D) / 2 (non dispo N)',
    ],
    [
        'id' => 'STI2023_rattrapage',
        'year' => '2023',
        'session' => 'Session 2023 — Rattrapage',
        'title' => 'Livraison de colis (RapideCol)',
        'summary' => 'Enregistrement des colis expéditeur/destinataire et suivi des livraisons entre deux dates.',
        'folder' => 'STI2023_rattrapage',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2023_rattrapage.md',
        'pdf' => 'Sujets/sti-rattrapage-2023.pdf',
        'archive' => 'Sujets/sti-rattrapage-2023.rar',
        'db' => 'sti2023_rattrapage',
        'sql' => 'gestioncolis.sql',
        'has_flash' => false,
        'test_data' => 'CIN exp. 12345678 · Transporteurs AE512, BC542, B2355',
    ],
    [
        'id' => 'STI2024_8h30',
        'year' => '2024',
        'session' => 'Session 2024 — 8h30',
        'title' => 'Entretien collaboratif des jardins publics',
        'summary' => 'Inscription des habitants et gestion collaborative des parcelles de jardins municipaux.',
        'folder' => 'STI2024_8h30',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2024_8h30.md',
        'pdf' => 'Sujets/sti-8h30-2024.pdf',
        'archive' => 'Sujets/sti-8h30-2024.rar',
        'db' => 'sti2024_8h30',
        'sql' => 'sti2024_8h30.sql',
        'has_flash' => false,
        'test_data' => 'Membre 1 / mdp Abc123 · Jardins J1 et R3 (parcelles 1–8)',
    ],
    [
        'id' => 'STI2024_rattrapage',
        'year' => '2024',
        'session' => 'Session 2024 — Rattrapage',
        'title' => 'Partage de taxis',
        'summary' => 'Ajout de trajets de taxis partagés et mise à jour des places et options du véhicule.',
        'folder' => 'STI2024_rattrapage',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2024_rattrapage.md',
        'pdf' => 'Sujets/sti-rattrapage-2024.pdf',
        'archive' => 'Sujets/sti-rattrapage-2024.zip',
        'db' => 'sti2024_rattrapage',
        'sql' => 'sti2024_rattrapage.sql',
        'has_flash' => false,
        'test_data' => 'Taxi 245TU5679 (mdp Xab123) · 248TU34 (Y12345) · 246TU460 (Azerty)',
    ],
    [
        'id' => 'STI2025_8h30',
        'year' => '2025',
        'session' => 'Session 2025 — 8h30',
        'title' => 'Droits d\'accès (Futura Horizon AI)',
        'summary' => 'Gestion des utilisateurs et des droits d\'accès aux documents partagés sur le serveur.',
        'folder' => 'STI2025_8h30',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2025_8h30.md',
        'pdf' => 'Sujets/sti-8h30-2025.pdf',
        'archive' => 'Sujets/sti-8h30-2025.rar',
        'db' => 'sti2025_8h30',
        'sql' => 'tables.sql',
        'has_flash' => false,
        'test_data' => 'Utilisateur U001 (Ali GAFSI) · Document D0001',
    ],
    [
        'id' => 'STI2025_rattrapage',
        'year' => '2025',
        'session' => 'Session 2025 — Rattrapage',
        'title' => 'Évaluation d\'une compétition',
        'summary' => 'Saisie et traitement d\'évaluations avec contrôles JavaScript, CSS3 et PHP/MySQL.',
        'folder' => 'STI2025_rattrapage',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2025_rattrapage.md',
        'pdf' => 'Sujets/sti-rattrapage-2025.pdf',
        'archive' => 'Sujets/Sti-rattrapage-2025.rar',
        'db' => 'sti2025_rattrapage',
        'sql' => 'tables.sql',
        'has_flash' => false,
        'test_data' => 'Chef 22550022 (Mouna GHARBI) à évaluer · 22998877 (terminé)',
    ],
    [
        'id' => 'STI2026_8h30',
        'year' => '2026',
        'session' => 'Session 2026 — 8h30',
        'title' => 'Fabrication et évaluation de bijoux (Aurythia)',
        'summary' => 'Ajout et évaluation des bijoux fabriqués par la société Aurythia.',
        'folder' => 'STI2026_8h30',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2026_8h30.md',
        'pdf' => 'Sujets/sti-8h30-2026.pdf',
        'archive' => 'Sujets/sti-8h30-2026.rar',
        'db' => 'sti2026_8h30',
        'sql' => 'bijoux.sql',
        'has_flash' => false,
        'test_data' => 'Bijou bg123 (bague) · Artisan A24',
    ],
    [
        'id' => 'STI2026_11h30',
        'year' => '2026',
        'session' => 'Session 2026 — 11h30',
        'title' => 'Croisières maritimes (Marivana Voyages)',
        'summary' => 'Recherche de croisières par destination/dates et réservation de places en ligne.',
        'folder' => 'STI2026_11h30',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2026_11h30.md',
        'pdf' => 'Sujets/sti-11h30-2026.pdf',
        'archive' => 'Sujets/sti-11h30-2026.rar',
        'db' => 'sti2026_11h30',
        'sql' => 'croisiere.sql',
        'has_flash' => false,
        'test_data' => 'Croisière 104 (Alexandrie) · Clients 01234567 / A123456789',
    ],
    [
        'id' => 'STI2026_rattrapage',
        'year' => '2026',
        'session' => 'Session 2026 — Rattrapage',
        'title' => 'Gestion et évaluation de modèles IA',
        'summary' => 'Ajout de modèles d\'IA / versions et enregistrement des mesures de performance (précision, latence).',
        'folder' => 'STI2026_rattrapage',
        'entry' => 'index.html',
        'extra_links' => [],
        'enonce' => 'Enonces/STI2026_rattrapage.md',
        'pdf' => 'Sujets/Sti-rattrapage-2026.pdf',
        'archive' => 'Sujets/Sti-rattrapage-2026.rar',
        'db' => 'sti2026_rattrapage',
        'sql' => 'sti2026_rattrapage.sql',
        'has_flash' => false,
        'test_data' => 'Modèles 001 (GPT), 002 (LLaMa), 003 (Random Forest)',
    ],
];

// Index par ID pour la validation stricte des actions POST
$epreuvesById = [];
foreach ($epreuves as $item) {
    $epreuvesById[$item['id']] = $item;
}

// Connexion au serveur MySQL
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqlOk = false;
$mysqlError = null;
$conn = null;
$installedDbs = [];

try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS);
    mysqli_set_charset($conn, 'utf8mb4');
    $mysqlOk = true;
} catch (Throwable $e) {
    $mysqlError = $e->getMessage();
}

function fetchDatabases(mysqli $conn): array
{
    $dbs = [];
    $res = mysqli_query($conn, 'SHOW DATABASES');
    while ($row = mysqli_fetch_row($res)) {
        $name = (string) $row[0];
        $dbs[strtolower($name)] = $name;
    }
    mysqli_free_result($res);
    return $dbs;
}

function countTables(mysqli $conn, string $dbName): int
{
    $safe = str_replace('`', '``', $dbName);
    $res = mysqli_query($conn, "SHOW TABLES FROM `{$safe}`");
    $count = mysqli_num_rows($res);
    mysqli_free_result($res);
    return $count;
}

function drainMultiQuery(mysqli $conn): void
{
    do {
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));
}

function installDatabase(mysqli $conn, array $target, bool $dropFirst = false): int
{
    $dbName = $target['db'];
    $sqlFile = ($target['folder'] && $target['sql'])
        ? __DIR__ . DIRECTORY_SEPARATOR . $target['folder'] . DIRECTORY_SEPARATOR . $target['sql']
        : null;

    if (!$dbName || !$sqlFile || !is_file($sqlFile)) {
        throw new RuntimeException("Aucun fichier SQL disponible pour {$target['id']}.");
    }

    $sqlContent = file_get_contents($sqlFile);
    if ($sqlContent === false || trim($sqlContent) === '') {
        throw new RuntimeException("Impossible de lire le fichier SQL ({$target['sql']}).");
    }

    $sqlContent = preg_replace('/^\xEF\xBB\xBF/', '', $sqlContent) ?? $sqlContent;
    $safeDb = str_replace('`', '``', $dbName);

    if ($dropFirst) {
        mysqli_query($conn, "DROP DATABASE IF EXISTS `{$safeDb}`");
    }
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `{$safeDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    mysqli_select_db($conn, $dbName);

    mysqli_query($conn, 'SET FOREIGN_KEY_CHECKS = 0');
    mysqli_multi_query($conn, $sqlContent);
    drainMultiQuery($conn);
    mysqli_query($conn, 'SET FOREIGN_KEY_CHECKS = 1');

    return countTables($conn, $dbName);
}

// Traitement des actions POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $id = (string) ($_POST['id'] ?? '');
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($csrfToken, $token)) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Jeton de sécurité invalide. Veuillez recharger la page.'];
    } elseif (!$mysqlOk || !$conn) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Connexion MySQL impossible : ' . ($mysqlError ?? 'serveur arrêté')];
    } else {
        try {
            if ($action === 'install' || $action === 'reinstall') {
                if (!isset($epreuvesById[$id])) {
                    throw new RuntimeException('Épreuve introuvable.');
                }
                $target = $epreuvesById[$id];
                $nbTables = installDatabase($conn, $target, $action === 'reinstall');
                $verb = $action === 'reinstall' ? 'réinstallée' : 'installée';
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'msg' => "Base « {$target['db']} » {$verb} avec succès ({$nbTables} table" . ($nbTables > 1 ? 's' : '') . ").",
                ];
            } elseif ($action === 'uninstall') {
                if (!isset($epreuvesById[$id]) || !$epreuvesById[$id]['db']) {
                    throw new RuntimeException('Épreuve ou base introuvable.');
                }
                $dbName = $epreuvesById[$id]['db'];
                $safeDb = str_replace('`', '``', $dbName);
                mysqli_query($conn, "DROP DATABASE IF EXISTS `{$safeDb}`");
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'msg' => "Base « {$dbName} » désinstallée avec succès.",
                ];
            } elseif ($action === 'install_all') {
                $ok = 0;
                $failed = [];
                foreach ($epreuves as $item) {
                    if ($item['db'] !== null && $item['sql'] !== null) {
                        try {
                            installDatabase($conn, $item, false);
                            $ok++;
                        } catch (Throwable $ex) {
                            $failed[] = "{$item['id']} ({$ex->getMessage()})";
                        }
                    }
                }
                if (empty($failed)) {
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Toutes les bases ({$ok}) ont été installées avec succès."];
                } else {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => "{$ok} base(s) installée(s). Erreurs : " . implode(' ; ', $failed)];
                }
            } elseif ($action === 'uninstall_all') {
                $ok = 0;
                foreach ($epreuves as $item) {
                    if ($item['db'] !== null) {
                        $safeDb = str_replace('`', '``', $item['db']);
                        mysqli_query($conn, "DROP DATABASE IF EXISTS `{$safeDb}`");
                        $ok++;
                    }
                }
                $_SESSION['flash'] = ['type' => 'success', 'msg' => "Toutes les bases du projet ({$ok}) ont été désinstallées."];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Action non reconnue.'];
            }
        } catch (Throwable $e) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'msg' => "Erreur : " . $e->getMessage(),
            ];
        }
    }

    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if ($mysqlOk && $conn) {
    $installedDbs = fetchDatabases($conn);
}

// Statistiques globales et état par épreuve
$totalEpreuves = count($epreuves);
$totalSolutions = 0;
$totalInstallable = 0;
$totalInstalled = 0;
$years = [];

foreach ($epreuves as &$e) {
    $years[$e['year']] = true;
    $hasFolder = $e['folder'] !== null && is_dir(__DIR__ . DIRECTORY_SEPARATOR . $e['folder']);
    $e['has_solution'] = $hasFolder;
    if ($hasFolder) {
        $totalSolutions++;
    }

    $e['has_enonce'] = is_file(__DIR__ . DIRECTORY_SEPARATOR . $e['enonce']);
    $e['has_sql'] = ($e['folder'] !== null && $e['sql'] !== null)
        && is_file(__DIR__ . DIRECTORY_SEPARATOR . $e['folder'] . DIRECTORY_SEPARATOR . $e['sql']);

    $e['db_installed'] = false;
    $e['db_real_name'] = $e['db'];
    $e['table_count'] = null;

    if ($e['db'] !== null) {
        if ($e['has_sql']) {
            $totalInstallable++;
        }
        $lowerDb = strtolower($e['db']);
        if ($mysqlOk && $conn && isset($installedDbs[$lowerDb])) {
            $e['db_installed'] = true;
            $e['db_real_name'] = $installedDbs[$lowerDb];
            if ($e['has_sql']) {
                $totalInstalled++;
            }
            try {
                $e['table_count'] = countTables($conn, $e['db_real_name']);
            } catch (Throwable $ignore) {
                $e['table_count'] = null;
            }
        }
    }

    if (!$e['has_solution']) {
        $e['status'] = 'enonce_only';
    } elseif ($e['db'] === null) {
        $e['status'] = 'none';
    } elseif ($e['db_installed']) {
        $e['status'] = 'installed';
    } elseif (!$e['has_sql']) {
        $e['status'] = 'missing_sql';
    } else {
        $e['status'] = 'not_installed';
    }

    $e['tech'] = !$e['has_solution'] ? 'sti_enonce' : ($e['db'] !== null ? 'php_mysql' : 'js_only');
}
unset($e);

$yearsList = array_map('strval', array_keys($years));
sort($yearsList);

function h(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correction Sujets BAC TIC / STI (2008–2026)</title>
    <style>
        :root {
            --bg: #f4f6f9;
            --surface: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --success: #15803d;
            --success-bg: #dcfce7;
            --danger: #b91c1c;
            --danger-bg: #fee2e2;
            --warn: #b45309;
            --warn-bg: #fef3c7;
            --neutral-bg: #f3f4f6;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 24px 16px 48px;
        }

        header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        h1 { margin: 0; font-size: 1.65rem; letter-spacing: -0.02em; }
        .subtitle { margin: 4px 0 0; color: var(--muted); font-size: 0.95rem; }

        .header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .mysql-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .mysql-pill.ok { background: var(--success-bg); color: var(--success); }
        .mysql-pill.err { background: var(--danger-bg); color: var(--danger); }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: currentColor; }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            box-shadow: var(--shadow);
        }

        .stat-value { font-size: 1.5rem; font-weight: 700; line-height: 1.2; }
        .stat-label { font-size: 0.85rem; color: var(--muted); }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 0.95rem;
            border: 1px solid transparent;
        }

        .alert.success { background: var(--success-bg); color: var(--success); border-color: #bbf7d0; }
        .alert.error { background: var(--danger-bg); color: var(--danger); border-color: #fecaca; }
        .alert.warning { background: var(--warn-bg); color: var(--warn); border-color: #fde68a; }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
        }

        .filters input,
        .filters select {
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 0.9rem;
            color: var(--text);
            background: #fff;
        }

        .filters input { flex: 1 1 220px; min-width: 180px; }
        .filters .count-label { margin-left: auto; font-size: 0.85rem; color: var(--muted); }

        .bulk-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin-bottom: 16px;
        }

        .bulk-bar form { display: inline; margin: 0; }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 16px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        .card-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }

        .card-meta { display: flex; flex-direction: column; gap: 2px; }
        .card-id { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--primary); }
        .card-session { font-size: 0.8rem; color: var(--muted); }

        .badges { display: flex; flex-wrap: wrap; gap: 4px; justify-content: flex-end; }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge.installed { background: var(--success-bg); color: var(--success); }
        .badge.not_installed { background: var(--neutral-bg); color: #374151; }
        .badge.missing_sql { background: var(--warn-bg); color: var(--warn); }
        .badge.none { background: #eef2ff; color: #4338ca; }
        .badge.enonce_only { background: #ecfeff; color: #0e7490; }
        .badge.flash { background: #fdf2f8; color: #9d174d; }

        .card-title { margin: 0; font-size: 1.05rem; font-weight: 700; color: var(--text); }
        .card-summary { margin: 0; font-size: 0.9rem; color: #4b5563; flex-grow: 1; }

        .db-info {
            font-size: 0.81rem;
            color: var(--muted);
            background: #f9fafb;
            border: 1px dashed var(--border);
            border-radius: 6px;
            padding: 6px 10px;
        }

        .db-info code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.79rem;
            color: var(--text);
        }

        .test-hint {
            margin-top: 4px;
            color: #374151;
            font-size: 0.78rem;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 4px;
            padding-top: 10px;
            border-top: 1px solid var(--border);
        }

        .actions form { display: inline; margin: 0; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.81rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background 0.12s ease, border-color 0.12s ease, color 0.12s ease;
        }

        .btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover:not(:disabled) { background: var(--primary-hover); }
        .btn-outline { background: #fff; color: #374151; border-color: var(--border); }
        .btn-outline:hover:not(:disabled) { background: #f9fafb; border-color: #d1d5db; }
        .btn-install { background: var(--success); color: #fff; }
        .btn-install:hover:not(:disabled) { background: #166534; }
        .btn-reinstall { background: #fff; color: #0369a1; border-color: #bae6fd; }
        .btn-reinstall:hover:not(:disabled) { background: #e0f2fe; }
        .btn-uninstall { background: #fff; color: var(--danger); border-color: #fecaca; }
        .btn-uninstall:hover:not(:disabled) { background: var(--danger-bg); }

        .empty-state {
            display: none;
            text-align: center;
            padding: 36px;
            color: var(--muted);
            background: var(--surface);
            border: 1px dashed var(--border);
            border-radius: 10px;
        }

        footer {
            margin-top: 32px;
            text-align: center;
            font-size: 0.82rem;
            color: var(--muted);
        }

        footer a { color: var(--primary); text-decoration: none; }
        .hidden { display: none !important; }
    </style>
</head>
<body>
<div class="container">
    <header>
        <div>
            <h1>Sujets &amp; Corrigés — BAC TIC / STI (2008–2026)</h1>
            <p class="subtitle">Section Sciences de l'informatique — TIC (2008–2021) puis STI (à partir de 2022) · Énoncés Markdown/SVG et gestion des bases MySQL</p>
        </div>
        <div class="header-actions">
            <div class="mysql-pill <?= $mysqlOk ? 'ok' : 'err' ?>">
                <span class="dot"></span>
                <?= $mysqlOk ? 'MySQL connecté (' . h(DB_HOST) . ')' : 'MySQL non disponible' ?>
            </div>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
            <?= h($flash['msg']) ?>
        </div>
    <?php endif; ?>

    <?php if (!$mysqlOk): ?>
        <div class="alert warning">
            Impossible de se connecter à MySQL (<code><?= h(DB_USER . '@' . DB_HOST) ?></code>).
            Démarrez le service MySQL dans XAMPP pour installer ou désinstaller les bases de données.
            <br><small><?= h((string) $mysqlError) ?></small>
        </div>
    <?php endif; ?>

    <section class="stats">
        <div class="stat-card">
            <div class="stat-value"><?= $totalEpreuves ?></div>
            <div class="stat-label">Épreuves recensées</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= $totalSolutions ?> / <?= $totalEpreuves ?></div>
            <div class="stat-label">Solutions disponibles</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= $totalInstalled ?> / <?= $totalInstallable ?></div>
            <div class="stat-label">Bases SQL installées</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= count($yearsList) ?></div>
            <div class="stat-label">Sessions (2008–2026)</div>
        </div>
    </section>

    <section class="bulk-bar">
        <form method="post" onsubmit="return confirm('Installer toutes les bases de données SQL disponibles (<?= $totalInstallable ?>) ?');">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="action" value="install_all">
            <button type="submit" class="btn btn-install" <?= $mysqlOk ? '' : 'disabled' ?>>Tout installer</button>
        </form>
        <form method="post" onsubmit="return confirm('Désinstaller toutes les bases de données du projet ?');">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="action" value="uninstall_all">
            <button type="submit" class="btn btn-uninstall" <?= $mysqlOk && $totalInstalled > 0 ? '' : 'disabled' ?>>Tout désinstaller</button>
        </form>
        <a class="btn btn-outline" href="enonce.php?file=aides_pedagogiques_annexes.md" target="_blank" rel="noopener">Annexes pédagogiques (2024–2025)</a>
        <?php if (is_file(__DIR__ . '/Enonces/annexes_p_dagogiques_2026.md')): ?>
            <a class="btn btn-outline" href="enonce.php?file=annexes_p_dagogiques_2026.md" target="_blank" rel="noopener">Annexes pédagogiques (2026)</a>
        <?php endif; ?>
    </section>

    <section class="filters">
        <input type="search" id="searchInput" placeholder="Rechercher par année, thème, base de données, donnée de test…">
        <select id="yearFilter" aria-label="Filtrer par année">
            <option value="">Toutes les années</option>
            <?php foreach ($yearsList as $year): ?>
                <option value="<?= h($year) ?>"><?= h($year) ?></option>
            <?php endforeach; ?>
        </select>
        <select id="typeFilter" aria-label="Filtrer par technologie">
            <option value="">Tous les types</option>
            <option value="php_mysql">PHP / MySQL (corrigés)</option>
            <option value="js_only">JS uniquement (corrigés)</option>
            <option value="flash">Avec Flash</option>
            <option value="sti_enonce">2021–2026 (énoncés)</option>
        </select>
        <select id="statusFilter" aria-label="Filtrer par état">
            <option value="">Tous les statuts</option>
            <option value="installed">BD installée</option>
            <option value="not_installed">BD non installée</option>
            <option value="none">Sans BD</option>
            <option value="enonce_only">Énoncé seul</option>
        </select>
        <span class="count-label" id="visibleCount"><?= $totalEpreuves ?> épreuve(s)</span>
    </section>

    <div class="grid" id="cardsGrid">
        <?php foreach ($epreuves as $e): ?>
            <?php
            $statusLabel = match ($e['status']) {
                'installed' => 'BD installée',
                'not_installed' => 'Non installée',
                'missing_sql' => 'SQL manquant',
                'enonce_only' => ((int) $e['year'] <= 2021 ? 'Énoncé TIC' : 'Énoncé STI'),
                default => 'Sans BD',
            };
            $searchText = strtolower(
                $e['id'] . ' ' . $e['year'] . ' ' . $e['session'] . ' ' .
                $e['title'] . ' ' . $e['summary'] . ' ' . ($e['db'] ?? '') . ' ' . ($e['test_data'] ?? '')
            );
            ?>
            <article class="card"
                     data-year="<?= h($e['year']) ?>"
                     data-status="<?= h($e['status']) ?>"
                     data-tech="<?= h($e['tech']) ?>"
                     data-flash="<?= $e['has_flash'] ? '1' : '0' ?>"
                     data-search="<?= h($searchText) ?>">
                <div class="card-head">
                    <div class="card-meta">
                        <span class="card-id"><?= h($e['id']) ?></span>
                        <span class="card-session"><?= h($e['session']) ?></span>
                    </div>
                    <div class="badges">
                        <?php if ($e['has_flash']): ?>
                            <span class="badge flash">Flash</span>
                        <?php endif; ?>
                        <span class="badge <?= h($e['status']) ?>"><?= h($statusLabel) ?></span>
                    </div>
                </div>

                <h2 class="card-title"><?= h($e['title']) ?></h2>
                <p class="card-summary"><?= h($e['summary']) ?></p>

                <?php if ($e['db'] !== null): ?>
                    <div class="db-info">
                        <div>
                            Base : <code><?= h($e['db_real_name']) ?></code>
                            <?php if ($e['db_installed'] && $e['table_count'] !== null): ?>
                                — <strong><?= (int) $e['table_count'] ?></strong> table(s)
                            <?php elseif ($e['has_sql']): ?>
                                — dump : <code><?= h($e['sql']) ?></code>
                            <?php else: ?>
                                — <em>fichier .sql absent</em>
                            <?php endif; ?>
                        </div>
                        <?php if ($e['test_data']): ?>
                            <div class="test-hint">💡 <?= h($e['test_data']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="actions">
                    <?php if ($e['has_solution'] && $e['entry']): ?>
                        <a class="btn btn-primary"
                           href="<?= h($e['folder'] . '/' . $e['entry']) ?>"
                           target="_blank" rel="noopener">
                            Ouvrir la solution
                        </a>
                        <?php foreach ($e['extra_links'] as $link): ?>
                            <a class="btn btn-outline"
                               href="<?= h($e['folder'] . '/' . $link['path']) ?>"
                               target="_blank" rel="noopener">
                                <?= h($link['label']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if ($e['has_enonce']): ?>
                        <a class="btn btn-outline"
                           href="enonce.php?file=<?= h(urlencode(basename($e['enonce']))) ?>"
                           target="_blank" rel="noopener">
                            Énoncé
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($e['pdf']) && is_file(__DIR__ . '/' . $e['pdf'])): ?>
                        <a class="btn btn-outline" href="<?= h($e['pdf']) ?>" target="_blank" rel="noopener">
                            PDF
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($e['archive']) && is_file(__DIR__ . '/' . $e['archive'])): ?>
                        <a class="btn btn-outline" href="<?= h($e['archive']) ?>" download>
                            Ressources
                        </a>
                    <?php endif; ?>

                    <?php if ($e['db'] !== null && $e['has_sql'] && !$e['db_installed']): ?>
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                            <input type="hidden" name="action" value="install">
                            <input type="hidden" name="id" value="<?= h($e['id']) ?>">
                            <button type="submit" class="btn btn-install" <?= $mysqlOk ? '' : 'disabled' ?>>
                                Installer BD
                            </button>
                        </form>
                    <?php elseif ($e['db'] !== null && $e['db_installed']): ?>
                        <form method="post"
                              onsubmit="return confirm('Réinstaller la base « <?= h(addslashes($e['db_real_name'])) ?> » à son état initial ?');">
                            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                            <input type="hidden" name="action" value="reinstall">
                            <input type="hidden" name="id" value="<?= h($e['id']) ?>">
                            <button type="submit" class="btn btn-reinstall" <?= $mysqlOk ? '' : 'disabled' ?>>
                                Réinstaller
                            </button>
                        </form>
                        <form method="post"
                              onsubmit="return confirm('Supprimer la base « <?= h(addslashes($e['db_real_name'])) ?> » ?');">
                            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                            <input type="hidden" name="action" value="uninstall">
                            <input type="hidden" name="id" value="<?= h($e['id']) ?>">
                            <button type="submit" class="btn btn-uninstall" <?= $mysqlOk ? '' : 'disabled' ?>>
                                Désinstaller
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="empty-state" id="emptyState">
        Aucune épreuve ne correspond à votre recherche.
    </div>

    <footer>
        Archives complètes :
        <a href="TIC2008_2020.pdf" target="_blank" rel="noopener">TIC2008_2020.pdf</a>
        &middot;
        <a href="enonce.php?file=aides_pedagogiques_annexes.md" target="_blank" rel="noopener">Annexes pédagogiques (2024–2025)</a>
        <?php if (is_file(__DIR__ . '/Enonces/annexes_p_dagogiques_2026.md')): ?>
            &middot;
            <a href="enonce.php?file=annexes_p_dagogiques_2026.md" target="_blank" rel="noopener">Annexes pédagogiques (2026)</a>
        <?php endif; ?>
        &middot;
        <a href="enonce.php?file=readme.md" target="_blank" rel="noopener">readme.md</a>
    </footer>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const yearFilter = document.getElementById('yearFilter');
    const typeFilter = document.getElementById('typeFilter');
    const statusFilter = document.getElementById('statusFilter');
    const visibleCount = document.getElementById('visibleCount');
    const emptyState = document.getElementById('emptyState');
    const cards = Array.from(document.querySelectorAll('#cardsGrid .card'));

    function applyFilters() {
        const q = searchInput.value.trim().toLowerCase();
        const year = yearFilter.value;
        const type = typeFilter.value;
        const status = statusFilter.value;
        let shown = 0;

        for (const card of cards) {
            const matchText = !q || card.dataset.search.includes(q);
            const matchYear = !year || card.dataset.year === year;
            const matchStatus = !status || card.dataset.status === status;
            const matchType = !type
                || (type === 'flash' && card.dataset.flash === '1')
                || card.dataset.tech === type;

            const visible = matchText && matchYear && matchType && matchStatus;
            card.classList.toggle('hidden', !visible);
            if (visible) shown++;
        }

        visibleCount.textContent = shown + ' épreuve(s)';
        emptyState.style.display = shown === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', applyFilters);
    yearFilter.addEventListener('change', applyFilters);
    typeFilter.addEventListener('change', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
</script>
</body>
</html>
