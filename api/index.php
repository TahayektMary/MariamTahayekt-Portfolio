<?php
header("Content-Type: text/html; charset=UTF-8");

$categories = [
    [
        'id' => 'bdd', 'name' => 'Base de données', 'icon' => 'fa-database',
        'desc' => 'Conception de bases, SQL, procédures et fonctions MySQL',
        'items' => [
            ['TD 2 — Algorithmique & SQL', 'Document PDF / TD',
             'Exercices pratiques sur la conception de bases de données et les requêtes SQL.',
             'fa-solid fa-file-pdf', ['SQL', 'Conception'], 'TD2-SQL.pdf'],
            ['Atelier 1 — Gestion de données', 'Document PDF / Atelier',
             'Rapport de l’atelier consacré à la gestion de données : conception de la base et requêtes SQL.',
             'fa-solid fa-database', ['SQL', 'Base de données', 'Rapport'], 'Rapport_Atelier_SQL.pdf'],
            ['Atelier 2 — Procédures & Fonctions MySQL', 'Document PDF / Atelier',
             'Rapport sur la création et l’utilisation des procédures stockées et des fonctions en MySQL.',
             'fa-solid fa-gears', ['MySQL', 'Procédures', 'Fonctions'], 'Rapport_Atelier2_Procedures_Fonctions_MySQL.pdf'],
            ['Atelier 3 — TechLearn', 'Document PDF / Atelier',
             'Rapport de l’atelier TechLearn : conception et réalisation de la base de données de la plateforme.',
             'fa-solid fa-graduation-cap', ['SQL', 'TechLearn', 'Rapport'], 'Rapport_Atelier3_TechLearn.pdf'],
            ['Atelier 4 — Cours MySQL', 'Document PDF / Atelier',
             'Rapport de l’atelier consacré aux cours et aux manipulations pratiques de MySQL.',
             'fa-solid fa-database', ['MySQL', 'SQL', 'Cours'], 'Rapport_Atelier4_Cours_MySQL.pdf'],
            ['Atelier 5 — Dossiers Fonciers', 'Document PDF / Atelier',
             'Rapport complet sur la gestion des dossiers fonciers et les opérations réalisées dans la base de données.',
             'fa-solid fa-folder-tree', ['MySQL', 'Dossiers fonciers', 'Base de données'], 'Rapport_Atelier5_Dossiers_Fonciers_Complet.pdf'],
            ['Atelier 6 — Triggers MySQL', 'Document PDF / Atelier',
             'Rapport pratique sur la création, la gestion et le test des déclencheurs (triggers) en MySQL.',
             'fa-solid fa-gears', ['MySQL', 'Triggers', 'SQL'], 'Rapport_Atelier6_Triggers_MySQL.pdf'],
            ['Examen de fin de formation — Gestion des données (SQL)', 'Document PDF / Examen corrigé',
             'Correction de l’examen de fin de formation : conception de la base, requêtes SQL et justification des solutions.',
             'fa-solid fa-file-circle-check', ['SQL', 'Examen', 'Correction'], 'Corriger Examen de fin de formation — Gestion des données (SQL).pdf'],
        ],
    ],
    [
        'id' => 'mongodb', 'name' => 'NoSQL / MongoDB', 'icon' => 'fa-leaf',
        'desc' => 'Bases de données orientées documents avec MongoDB',
        'items' => [
            ['Atelier 1 — MongoDB', 'Document PDF / Atelier',
             'Rapport de l’atelier d’initiation à MongoDB : collections, documents et opérations CRUD.',
             'fa-solid fa-leaf', ['MongoDB', 'NoSQL', 'CRUD'], 'rapport_atelier1_mongodb (1).pdf'],
            ['Atelier 2 — MongoDB', 'Document PDF / Atelier',
             'Rapport de l’atelier consacré aux requêtes avancées MongoDB : filtres, agrégations et manipulation des données.',
             'fa-solid fa-leaf', ['MongoDB', 'NoSQL', 'Agrégation'], 'rapport_atelier2_mongodb.pdf'],
            ['Atelier 3 — MongoDB', 'Document PDF / Atelier',
             'Rapport de l’atelier consacré à la manipulation des tableaux MongoDB : recherche, mise à jour, suppression et upsert.',
             'fa-solid fa-leaf', ['MongoDB', 'NoSQL', 'Tableaux'], 'Rapport_Atelier3_MongoDB_TAHAYEKT_MARIAM.pdf'],

            ['Atelier 4 — MongoDB', 'Document PDF / Atelier',
             'Travaux pratiques consacrés à MongoDB.',
             'fa-solid fa-leaf', ['MongoDB', 'NoSQL'], 'Atelier4_MongoDB_TAHAYEKT_MARIAM.pdf'],
            ['Atelier 5 — MongoDB', 'Document PDF / Atelier',
             'Travaux pratiques consacrés à MongoDB.',
             'fa-solid fa-leaf', ['MongoDB', 'NoSQL'], 'Atelier5_MongoDB_TAHAYEKT_MARIAM.pdf'],
            ['Atelier 7 — EFF NoSQL', 'Document PDF / Atelier',
             'Évaluation de fin de formation portant sur les bases de données NoSQL.',
             'fa-solid fa-leaf', ['NoSQL', 'MongoDB', 'Évaluation'], 'Atelier7_EFF_NoSQL_TAHAYEKT_MARIAM.pdf'],
        ],
    ],
    [
        'id' => 'projet', 'name' => 'Gestion de projet', 'icon' => 'fa-list-check',
        'desc' => 'Planification, méthode PERT, Agile et Scrum',
        'items' => [
            ['Atelier-1 — Gestion de projet', 'Document PDF / Atelier',
             'Atelier pratique consacré à la gestion de projet, à la planification et à la réalisation des exercices.',
             'fa-solid fa-diagram-project', ['Gestion de projet', 'Planification', 'PERT'], 'Atelier-1-gestion-de-projet.pdf'],
            ['Atelier-2 — Gestion de projet Agile', 'Document PDF / Atelier',
             'Agile et Scrum appliqués au projet Quick Annonce : questions de cours, User Stories, Product Backlog et Sprint.',
             'fa-solid fa-list-check', ['Agile', 'Scrum', 'Jira'], 'Atelier2-Correction-Partie1.pdf'],
        ],
    ],
    [
        'id' => 'git', 'name' => 'Git & Versionning', 'icon' => 'fa-code-branch',
        'desc' => 'Gestion de versions et travail collaboratif',
        'items' => [
            ['Atelier-3 — Les bases de Git', 'Document PDF / Atelier',
             'Création d’un dépôt, staging, commits, historique et gestion de plusieurs fichiers avec Git.',
             'fa-brands fa-git-alt', ['Git', 'Versionning', 'Commits'], 'Atelier3-Git-Correction.pdf'],
        ],
    ],
    [
        'id' => 'javascript', 'name' => 'JavaScript', 'icon' => 'fa-scroll',
        'desc' => 'Ateliers JavaScript hébergés sur Vercel',
        'items' => [
            ['Atelier 1 — JavaScript', 'Application Web / Atelier',
             'Atelier pratique JavaScript, hébergé sur Vercel.',
             'fa-brands fa-js', ['JavaScript', 'Vercel'], 'https://atelier-1-js.vercel.app/', 'https://github.com/TahayektMary/atelier-1-js'],
            ['Atelier 2 — JavaScript', 'Application Web / Atelier',
             'Atelier pratique JavaScript, hébergé sur Vercel.',
             'fa-brands fa-js', ['JavaScript', 'Vercel'], 'https://atelier-2-js.vercel.app/', 'https://github.com/TahayektMary/atelier-2-js'],
            ['Atelier 3 — JavaScript', 'Application Web / Atelier',
             'Atelier pratique JavaScript, hébergé sur Vercel.',
             'fa-brands fa-js', ['JavaScript', 'Vercel'], 'https://atelier-3-js.vercel.app/', 'https://github.com/TahayektMary/atelier-3-js'],
        ],
    ],
    [
        'id' => 'react', 'name' => 'React', 'icon' => 'fa-atom',
        'desc' => 'Ateliers React publiés avec GitLab Pages',
        'items' => [
            ['Atelier 1 — React', 'Application Web / Atelier',
             'Premier atelier pratique React, publié en ligne.',
             'fa-brands fa-react', ['React', 'JavaScript'], 'https://reactapp-672a8a.gitlab.io/', 'https://gitlab.com/mariam-tahayekt/reactapp'],
            ['Atelier 2 — React', 'Application Web / Atelier',
             'Deuxième atelier pratique React, publié en ligne.',
             'fa-brands fa-react', ['React', 'JavaScript'], 'https://atelier2-06e2b0.gitlab.io/', 'https://gitlab.com/mariam-tahayekt/atelier2'],
            ['Atelier 3 — React', 'Application Web / Atelier',
             'Troisième atelier pratique React, publié en ligne.',
             'fa-brands fa-react', ['React', 'JavaScript'], 'https://atelier3-d46a2a.gitlab.io/', 'https://gitlab.com/mariam-tahayekt/atelier3'],
            ['Atelier 4 — React', 'Application Web / Atelier',
             'Préférences utilisateur : radio buttons, liste de villes dynamique, checkboxes avec useRef et récapitulatif.',
             'fa-brands fa-react', ['React', 'useState', 'useRef'], 'https://atelier4-fd74e8.gitlab.io/', 'https://gitlab.com/mariam-tahayekt/atelier4'],
        ],
    ],
    [
        'id' => 'design', 'name' => 'Design UI/UX', 'icon' => 'fa-pen-ruler',
        'desc' => 'Maquettes, interfaces et expérience utilisateur',
        'items' => [
            ['TP(3) FIGMA', 'Travail Pratique / Figma',
             'Conception d’une interface utilisateur moderne avec Figma : maquettes, mise en page et expérience utilisateur.',
             'fa-brands fa-figma', ['Figma', 'UI/UX', 'Maquettage'], 'TP3-FIGMA.pdf'],
            ['Maquette QuickAnnonces — UI/UX Design', 'Document PDF / Maquette',
             'Maquettes de l’application QuickAnnonces : conception des interfaces, parcours utilisateur et expérience utilisateur.',
             'fa-solid fa-pen-ruler', ['UI/UX', 'Maquettage', 'QuickAnnonces'], 'maquette-QuickAnnonces — UI_UX Design.pdf'],
        ],
    ],
    [
        'id' => 'programmation', 'name' => 'Programmation avancée', 'icon' => 'fa-code',
        'desc' => 'Programmation, logique avancée et développement logiciel',
        'items' => [
            ['Atelier 7 — Programmation avancée', 'Document PDF / Atelier',
             'Rapport de l’atelier consacré aux notions et aux exercices de programmation avancée.',
             'fa-solid fa-laptop-code', ['Programmation', 'Développement', 'Atelier'], 'Rapport_Atelier7_Programmation_Avancee.pdf'],
            ['Atelier 6 — BackOffice', 'Document PDF / Atelier',
             'Travaux pratiques consacrés à la réalisation et à la gestion d’un espace BackOffice.',
             'fa-solid fa-laptop-code', ['BackOffice', 'Développement', 'Atelier'], 'Atelier6_BackOffice_TAHAYEKT_MARIAM.pdf'],
        ],
    ],
    [
        'id' => 'autres', 'name' => 'Présentations', 'icon' => 'fa-users',
        'desc' => 'Ateliers de conception et de réalisation présentés en classe',
        'items' => [
            ['Atelier-6 — Gestion des Stagiaires', 'Document PDF / Atelier',
             'Présentation de l’atelier consacré à la gestion des stagiaires : conception et réalisation.',
             'fa-solid fa-users', ['Gestion des stagiaires', 'Présentation'], 'Gestion-Stagiaires-Presentation.pdf'],
        ],
    ],
];

$projects = [
    ['QuickAnnonces', 'Plateforme web dynamique de publication et de recherche de petites annonces en ligne.',
     ['PHP', 'MySQL', 'JavaScript', 'CSS3'],
     'https://images.unsplash.com/photo-1557821552-17105176677c?auto=format&fit=crop&w=600&q=80',
     'https://github.com/mariamtahayekt/QuickAnnonces', 'https://quick-annonces-3.vercel.app/'],
    ['Portfolio Personnel', 'Site vitrine professionnel moderne, performant et responsive.',
     ['HTML5', 'CSS3', 'PHP', 'Vercel'],
     '/image/mariam-image-pro.png',
     'https://github.com/mariamtahayekt/Portfolio'],
    ['Gestionnaire de Tâches', 'Application web interactive permettant la gestion de projets et la planification des tâches.',
     ['JavaScript', 'HTML/CSS', 'Local Storage'],
     'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80',
     'https://github.com/mariamtahayekt'],
];

$miniProjects = [
    ['Atelier UML — Agence Immobilière', 'Documentation / UML', 'fa-file-pdf', 'fa-diagram-project',
     'Conception et modélisation UML complète pour une application web de gestion immobilière.',
     ['UML', 'Conception Web', 'Analyse'], 'Tahayekt_Mariam_Atelier%20UML_immobili%C3%A8re.pdf'],
    ['Mini-Projet Application Web', 'Application Web', 'fa-code', 'fa-laptop-code',
     'Rapport technique et cahier des charges d’une application web dynamique.',
     ['PHP', 'MySQL', 'Documentation'], null],
    ['Atelier-1 — Gestion de projet (source)', 'Atelier / Gestion de projet', 'fa-file-code', 'fa-diagram-project',
     'Version PHP de l’atelier consacré à la gestion de projet, à la planification et aux exercices.',
     ['Gestion de projet', 'Planification', 'PERT'], 'Atelier-1%20%E2%80%94%20Gestion%20de%20projet.php'],
];

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function tags(array $t) {
    return '<div class="tech-tags">' .
        implode('', array_map(fn($x) => '<span class="tag">' . e($x) . '</span>', $t)) .
        '</div>';
}

function docButtons($file, $repo = null) {
    // Lien externe (site en ligne) : un seul bouton, sans téléchargement
    if (strpos($file, 'https://') === 0) {
        return '<div class="td-actions">'
            . '<a href="' . e($file) . '" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm"><i class="fa-solid fa-arrow-up-right-from-square"></i> Voir le projet</a>'
            . ($repo ? '<a href="' . e($repo) . '" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm"><i class="fa-brands fa-' . (strpos($repo, 'github.com') !== false ? 'github"></i> Code GitHub' : 'gitlab"></i> Code GitLab') . '</a>' : '')
            . '</div>';
    }

    $url = '/doc/' . str_replace('%2F', '/', rawurlencode($file));
    $name = $file;

    return '<div class="td-actions">'
        . '<a href="' . e($url) . '" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm"><i class="fa-solid fa-folder-open"></i> Ouvrir</a>'
        . '<a href="' . e($url) . '" download="' . e($name) . '" class="btn btn-secondary btn-sm"><i class="fa-solid fa-download"></i> Télécharger</a>'
        . '</div>';
}

$totalDocs = array_sum(array_map(fn($c) => count($c['items']), $categories));
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariam Tahayekt — Développeuse Web & Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-dark: #0a0f1d; --bg-light: #f8fafc;
            --text-main: #0f172a; --text-muted: #64748b; --text-light: #94a3b8;
            --primary: #0f172a; --accent: #6366f1; --accent-hover: #4f46e5;
            --accent-soft: rgba(99, 102, 241, 0.1); --border: #e2e8f0;
            --radius-lg: 16px; --radius-md: 12px; --radius-sm: 8px;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
            --shadow-md: 0 10px 25px -5px rgba(0,0,0,0.05);
            --shadow-lg: 0 20px 30px -10px rgba(99,102,241,0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background: var(--bg-light); color: var(--text-main); line-height: 1.6; overflow-x: hidden; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
        .section { padding: 6rem 0; }
        .section-alt { background: #f1f5f9; }
        .section-title { text-align: center; margin-bottom: 3.5rem; }
        .section-title h2 { font-size: 2.25rem; font-weight: 800; color: var(--primary); letter-spacing: -0.025em; }
        .section-title p { color: var(--text-muted); margin-top: 0.5rem; font-size: 1.05rem; }
        .badge { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.85rem; font-weight: 600; background: var(--accent-soft); color: var(--accent); margin-bottom: 1rem; }
        .btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.85rem 1.75rem; border-radius: var(--radius-md); font-weight: 600; font-size: 0.95rem; text-decoration: none; transition: var(--transition); cursor: pointer; border: none; }
        .btn-primary { background: var(--accent); color: #fff; box-shadow: 0 4px 14px rgba(99,102,241,0.35); }
        .btn-primary:hover { background: var(--accent-hover); transform: translateY(-2px); }
        .btn-secondary { background: #fff; color: var(--text-main); border: 1px solid var(--border); }
        .btn-secondary:hover { background: #f1f5f9; transform: translateY(-2px); }
        .btn-sm { padding: 0.5rem 1rem; font-size: 0.85rem; border-radius: var(--radius-sm); }
        .btn-disabled { opacity: .6; pointer-events: none; }
        .navbar { position: fixed; top: 0; left: 0; width: 100%; background: rgba(255,255,255,0.85); backdrop-filter: blur(12px); z-index: 1000; border-bottom: 1px solid rgba(226,232,240,0.8); }
        .nav-container { display: flex; justify-content: space-between; align-items: center; height: 80px; }
        .logo { font-weight: 800; font-size: 1.4rem; color: var(--primary); text-decoration: none; display: flex; align-items: center; gap: 0.5rem; }
        .logo span { color: var(--accent); }
        .nav-links { display: flex; gap: 1.8rem; list-style: none; }
        .nav-links a { text-decoration: none; color: var(--text-muted); font-weight: 500; font-size: 0.95rem; }
        .nav-links a:hover { color: var(--accent); }
        .mobile-toggle { display: none; background: none; border: none; font-size: 1.5rem; color: var(--primary); cursor: pointer; }
        .hero { padding-top: 10rem; padding-bottom: 6rem; background: radial-gradient(circle at 90% 10%, rgba(99,102,241,0.08) 0%, transparent 40%); }
        .hero-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 4rem; align-items: center; }
        .hero-content h1 { font-size: 3.5rem; font-weight: 800; line-height: 1.15; color: var(--primary); margin-bottom: 1rem; }
        .hero-subtitle { font-size: 1.35rem; color: var(--accent); font-weight: 600; margin-bottom: 1.25rem; }
        .hero-description { font-size: 1.1rem; color: var(--text-muted); margin-bottom: 2rem; max-width: 540px; }
        .hero-buttons { display: flex; gap: 1rem; margin-bottom: 2.5rem; flex-wrap: wrap; }
        .social-links { display: flex; gap: 1rem; }
        .social-btn { width: 42px; height: 42px; border-radius: 50%; background: #fff; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; color: var(--text-main); text-decoration: none; }
        .social-btn:hover { background: var(--accent); color: #fff; }
        .hero-image-wrapper { display: flex; justify-content: center; }
        .hero-image-card { width: 320px; height: 380px; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg); border: 4px solid #fff; }
        .hero-image-card img { width: 100%; height: 100%; object-fit: cover; }
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; }
        .about-text p { color: var(--text-muted); margin-bottom: 1.25rem; font-size: 1.05rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 1.5rem; }
        .stat-card { background: #fff; padding: 1.75rem; border-radius: var(--radius-md); border: 1px solid var(--border); box-shadow: var(--shadow-sm); }
        .stat-number { font-size: 2rem; font-weight: 800; color: var(--accent); }
        .stat-label { font-size: 0.95rem; color: var(--text-muted); font-weight: 500; }
        .skills-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(240px,1fr)); gap: 1.5rem; }
        .skill-card { background: #fff; padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border); display: flex; align-items: center; gap: 1.25rem; transition: var(--transition); }
        .skill-card:hover { border-color: var(--accent); transform: translateY(-3px); }
        .skill-icon { width: 50px; height: 50px; border-radius: var(--radius-sm); background: var(--accent-soft); color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
        .skill-info h3 { font-size: 1.05rem; font-weight: 700; }
        .skill-info p { font-size: .85rem; color: var(--text-muted); }
        .projects-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(340px,1fr)); gap: 2rem; }
        .td-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(320px,1fr)); gap: 2rem; }
        .project-card, .td-card { background: #fff; border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border); box-shadow: var(--shadow-sm); transition: var(--transition); display: flex; flex-direction: column; }
        .project-card:hover, .td-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-md); border-color: rgba(99,102,241,0.4); }
        .project-img { width: 100%; height: 200px; object-fit: cover; background: #e2e8f0; }
        .card-banner { display: flex; align-items: center; justify-content: center; color: var(--accent); background: linear-gradient(135deg,#0a0f1d,#1e293b); }
        .card-banner i { font-size: 3.5rem; }
        .project-content, .td-body { padding: 1.75rem; display: flex; flex-direction: column; flex-grow: 1; }
        .td-body { padding: 1.5rem; }
        .project-title { font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem; }
        .td-title { font-size: 1.15rem; font-weight: 700; margin-bottom: 0.5rem; }
        .project-desc, .td-desc { color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.25rem; flex-grow: 1; }
        .td-type { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--accent); margin-bottom: 0.25rem; }
        .tech-tags { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.25rem; }
        .tag { background: #f1f5f9; color: var(--text-muted); padding: 0.25rem 0.65rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
        .td-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .project-content .badge { align-self: flex-start; }
        .filters { display: flex; flex-wrap: wrap; justify-content: center; gap: .75rem; margin-bottom: 3rem; }
        .filter-btn { display: inline-flex; align-items: center; gap: .5rem; padding: .6rem 1.2rem; border-radius: 9999px; border: 1px solid var(--border); background: #fff; color: var(--text-muted); font-weight: 600; font-size: .9rem; cursor: pointer; transition: var(--transition); }
        .filter-btn:hover { border-color: var(--accent); color: var(--accent); }
        .filter-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; box-shadow: 0 4px 14px rgba(99,102,241,.35); }
        .filter-count { background: rgba(0,0,0,.08); border-radius: 9999px; padding: 0 .5rem; font-size: .75rem; }
        .filter-btn.active .filter-count { background: rgba(255,255,255,.25); }
        .cat-block { margin-bottom: 3.5rem; }
        .cat-block.hidden { display: none; }
        .cat-head { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--border); }
        .cat-icon { width: 48px; height: 48px; border-radius: var(--radius-md); background: var(--accent-soft); color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0; }
        .cat-head h3 { font-size: 1.5rem; font-weight: 800; color: var(--primary); }
        .cat-head p { color: var(--text-muted); font-size: .95rem; }
        .timeline { position: relative; max-width: 800px; margin: 0 auto; }
        .timeline::before { content: ''; position: absolute; left: 50%; top: 0; bottom: 0; width: 2px; background: var(--border); transform: translateX(-50%); }
        .timeline-item { position: relative; margin-bottom: 2.5rem; width: 50%; padding-right: 2.5rem; }
        .timeline-item:nth-child(even) { margin-left: 50%; padding-right: 0; padding-left: 2.5rem; }
        .timeline-dot { position: absolute; right: -8px; top: 0; width: 16px; height: 16px; border-radius: 50%; background: var(--accent); border: 4px solid #fff; }
        .timeline-item:nth-child(even) .timeline-dot { right: auto; left: -8px; }
        .timeline-content { background: #fff; padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border); }
        .timeline-date { font-size: 0.85rem; font-weight: 700; color: var(--accent); }
        .timeline-title { font-size: 1.1rem; font-weight: 700; }
        .timeline-subtitle { font-size: 0.9rem; color: var(--text-muted); }
        .contact-card-wrapper { background: #fff; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-md); padding: 3rem; display: grid; grid-template-columns: 1fr 1.2fr; gap: 3rem; }
        .contact-info-list { display: flex; flex-direction: column; gap: 1.5rem; margin-top: 2rem; }
        .contact-info-item { display: flex; align-items: center; gap: 1rem; }
        .contact-icon { width: 44px; height: 44px; border-radius: 50%; background: var(--accent-soft); color: var(--accent); display: flex; align-items: center; justify-content: center; }
        .contact-label { font-size: .8rem; color: var(--text-muted); }
        .contact-value { font-weight: 600; }
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 0.4rem; }
        .form-control { width: 100%; padding: 0.8rem 1rem; border-radius: var(--radius-sm); border: 1px solid var(--border); outline: none; font-size: 0.95rem; }
        .form-control:focus { border-color: var(--accent); }
        textarea.form-control { resize: vertical; min-height: 120px; }
        footer { background: var(--bg-dark); color: var(--text-light); padding: 3rem 0; text-align: center; }
        @media (max-width: 992px) {
            .hero-grid, .about-grid, .contact-card-wrapper { grid-template-columns: 1fr; }
            .hero { text-align: center; }
            .hero-description { margin: 0 auto 2rem; }
            .hero-buttons, .social-links { justify-content: center; }
            .timeline::before { left: 20px; }
            .timeline-item, .timeline-item:nth-child(even) { width: 100%; padding-left: 3rem; padding-right: 0; margin-left: 0; }
            .timeline-dot, .timeline-item:nth-child(even) .timeline-dot { left: 12px; }
        }
        @media (max-width: 768px) {
            .nav-links { position: absolute; top: 80px; left: 0; width: 100%; background: #fff; flex-direction: column; padding: 2rem; gap: 1.5rem; display: none; }
            .nav-links.active { display: flex; }
            .mobile-toggle { display: block; }
            .section { padding: 4rem 0; }
            .hero-content h1 { font-size: 2.5rem; }
            .projects-grid, .td-grid { grid-template-columns: 1fr; }
        }
    
/* ===== Nouveau style ===== */
:root{--bg-light:#faf7ff;--bg-dark:#170b2e;--text-main:#1b0f33;--primary:#1b0f33;--text-muted:#685d80;--accent:#7c3aed;--accent-hover:#6423d1;--accent-soft:#f0e7ff;--border:#e9defa;--pink:#ff5ca8;--peach:#ffb38a;--grad:linear-gradient(110deg,#7c3aed,#d6409f,#ff7a70);--radius-lg:26px;--shadow-lg:0 30px 60px -20px rgba(124,58,237,.45)}
h1,h2,h3,h4,.logo,.stat-number{font-family:'Syne',sans-serif}
.section-alt{background:#f3ecff}
.section-title h2{font-size:clamp(2rem,5vw,3rem)}
.section-title h2::after{content:'';display:block;width:70px;height:6px;margin:.6rem auto 0;border-radius:9px;background:var(--grad);transition:width .8s .2s}
.section-title.rv:not(.in) h2::after{width:0}
.btn{border-radius:99px}
.btn-primary,.btn-primary:hover,.filter-btn.active{background:var(--grad);background-size:180% 100%;border-color:transparent}
.btn-primary:hover{background-position:100% 0}
#progress{position:fixed;top:0;left:0;height:4px;width:100%;background:var(--grad);transform-origin:0 0;transform:scaleX(0);z-index:2000}
.navbar{background:rgba(250,247,255,.8)}
.nav-links a.on{color:var(--accent);font-weight:700}
.hero{position:relative;overflow:hidden;min-height:100vh;display:flex;align-items:center;background:var(--bg-dark);color:#fff}
.hero::before,.hero::after{content:'';position:absolute;width:520px;height:520px;border-radius:50%;filter:blur(90px);opacity:.55;background:#7c3aed;top:-120px;left:-120px;animation:drift 12s ease-in-out infinite alternate}
.hero::after{background:var(--pink);top:auto;left:auto;right:-140px;bottom:-180px;animation-delay:-6s}
.hero .container{position:relative;z-index:1;width:100%}
.hero-content h1{color:#fff;font-size:clamp(2.6rem,6.5vw,4.8rem);line-height:1.05}
.hero-subtitle{color:var(--peach);min-height:2.2em}
.hero-subtitle::after{content:'|';margin-left:3px;animation:blink 1s steps(1) infinite}
.hero-description{color:#cfc3e8}
.hero .badge{background:#ffffff17;color:#ffd5e8}
.hero .badge i{animation:blink 1.6s infinite}
.hero-content>*{animation:up .8s both}
.hero-content>:nth-child(2){animation-delay:.1s}.hero-content>:nth-child(3){animation-delay:.2s}.hero-content>:nth-child(4){animation-delay:.3s}.hero-content>:nth-child(5){animation-delay:.4s}.hero-content>:nth-child(6){animation-delay:.5s}
.hero-image-wrapper{animation:float 6s ease-in-out infinite}
.hero-image-card{width:min(340px,80vw);height:420px;border:6px solid #ffffff26;border-radius:50% 50% 30px 30%/40% 40% 30px 30px;box-shadow:var(--shadow-lg)}
.marquee{overflow:hidden;background:var(--grad);color:#fff;padding:1rem 0;white-space:nowrap;font:700 1.3rem 'Syne',sans-serif}
.marquee div{display:inline-block;animation:scroll 22s linear infinite}
.marquee span{margin:0 1.5rem}
.stat-card{border-radius:var(--radius-lg)}
.stat-card:nth-child(1),.stat-card:nth-child(4){background:var(--bg-dark);color:#fff}
.stat-card:nth-child(1) .stat-label,.stat-card:nth-child(4) .stat-label{color:#cfc3e8}
.stat-number{color:#c2409f;font-size:2.6rem}
.skill-card,.filter-btn{border-radius:99px}
.skill-icon{border-radius:50%;transition:.4s}
.skill-card:hover .skill-icon{background:var(--grad);color:#fff;transform:rotate(360deg)}
.project-card,.td-card{position:relative}
.project-card:hover,.td-card:hover{box-shadow:var(--shadow-lg);transform:perspective(900px) rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg)) translateY(-8px)}
.card-banner{background:var(--grad);color:#fff;position:relative;overflow:hidden}
.card-banner::after{content:'';position:absolute;inset:0;background:linear-gradient(115deg,transparent 35%,#ffffff55 50%,transparent 65%);transform:translateX(-100%);transition:transform .8s}
.td-card:hover .card-banner::after,.project-card:hover .card-banner::after{transform:translateX(100%)}
.card-banner i{transition:transform .4s}
.td-card:hover .card-banner i,.project-card:hover .card-banner i{transform:scale(1.2) rotate(-8deg)}
.timeline::before{background:var(--grad)}
footer{color:#cfc3e8}
.rv{opacity:0}
.rv.in{animation:up .7s both}
@keyframes up{from{opacity:0;transform:translateY(35px)}to{opacity:1;transform:none}}
@keyframes drift{to{transform:translate(120px,80px) scale(1.2)}}
@keyframes float{50%{transform:translateY(-18px)}}
@keyframes blink{50%{opacity:0}}
@keyframes scroll{to{transform:translateX(-100%)}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}.rv{opacity:1}}
</style>
</head>
<body>
<div id="progress"></div>

<nav class="navbar">
    <div class="container nav-container">
        <a href="#" class="logo"><i class="fa-solid fa-code"></i> Mariam<span>.dev</span></a>
        <button class="mobile-toggle" id="mobileMenuBtn" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
        <ul class="nav-links" id="navLinks">
            <li><a href="#about">À propos</a></li>
            <li><a href="#skills">Compétences</a></li>
            <li><a href="#projects">Projets</a></li>
            <li><a href="#mini-projets">Mini-Projets</a></li>
            <li><a href="#td">TD & TP</a></li>
            <li><a href="#timeline">Parcours</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </div>
</nav>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="badge"><i class="fa-solid fa-circle-dot"></i> Disponible pour stage / projets</span>
            <h1>Mariam Tahayekt</h1>
            <div class="hero-subtitle">Étudiante en Développement Digital</div>
            <p class="hero-description">
                Passionnée par le développement web moderne, la création d’interfaces intuitives
                et la résolution de problèmes complexes à travers un code propre et efficace.
            </p>
            <div class="hero-buttons">
                <a href="#projects" class="btn btn-primary"><i class="fa-solid fa-briefcase"></i> Voir mes projets</a>
                <a href="/doc/TAHAYEKT MARIAM CV .pdf" target="_blank" class="btn btn-secondary">
                    <i class="fa-solid fa-download"></i> Télécharger mon CV
                </a>
            </div>
            <div class="social-links">
                <a href="https://github.com/mariamtahayekt" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                <a href="https://linkedin.com/in/mariamtahayekt" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="mailto:contact@mariamtahayekt.dev" class="social-btn" aria-label="Email"><i class="fa-regular fa-envelope"></i></a>
            </div>
        </div>
        <div class="hero-image-wrapper">
            <div class="hero-image-card">
                <img src="/image/mariam-image-pro.png" alt="Mariam Tahayekt"
                     onerror="this.src='https://via.placeholder.com/320x380?text=Mariam+Tahayekt'">
            </div>
        </div>
    </div>
</section>

<div class="marquee" aria-hidden="true"><div><span>React</span>✦<span>JavaScript</span>✦<span>PHP</span>✦<span>MySQL</span>✦<span>MongoDB</span>✦<span>UI/UX Design</span>✦<span>Git</span>✦<span>React</span>✦<span>JavaScript</span>✦<span>PHP</span>✦<span>MySQL</span>✦<span>MongoDB</span>✦<span>UI/UX Design</span>✦<span>Git</span>✦</div><div><span>React</span>✦<span>JavaScript</span>✦<span>PHP</span>✦<span>MySQL</span>✦<span>MongoDB</span>✦<span>UI/UX Design</span>✦<span>Git</span>✦<span>React</span>✦<span>JavaScript</span>✦<span>PHP</span>✦<span>MySQL</span>✦<span>MongoDB</span>✦<span>UI/UX Design</span>✦<span>Git</span>✦</div></div>

<section id="about" class="section">
    <div class="container">
        <div class="section-title">
            <h2>À Propos de moi</h2>
            <p>Découvrez mon profil, mon parcours et ma passion pour le web</p>
        </div>
        <div class="about-grid">
            <div class="about-text">
                <p>Actuellement étudiante en <strong>Développement Digital</strong>, je me spécialise dans le développement d'applications web modernes et réactives.</p>
                <p>Curieuse et rigoureuse, j'accorde une grande importance à la qualité du code, à l'architecture logicielle et aux meilleures pratiques du secteur.</p>
            </div>
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-number">05+</div><div class="stat-label">Projets Réalisés</div></div>
                <div class="stat-card"><div class="stat-number">08+</div><div class="stat-label">Technologies Maîtrisées</div></div>
                <div class="stat-card"><div class="stat-number"><?= str_pad($totalDocs, 2, '0', STR_PAD_LEFT) ?>+</div><div class="stat-label">TD & Travaux Pratiques</div></div>
                <div class="stat-card"><div class="stat-number">100%</div><div class="stat-label">Engagement & Passion</div></div>
            </div>
        </div>
    </div>
</section>

<section id="skills" class="section section-alt">
    <div class="container">
        <div class="section-title">
            <h2>Compétences Techniques</h2>
            <p>Les technologies et outils que j'utilise au quotidien</p>
        </div>
        <div class="skills-grid">
            <?php
            $skills = [
                ['fa-brands fa-html5', 'HTML5', 'Sémantique & Accessibilité'],
                ['fa-brands fa-css3-alt', 'CSS3', 'Flexbox, Grid, Animations'],
                ['fa-brands fa-js', 'JavaScript', 'ES6+, DOM, Async/Fetch'],
                ['fa-brands fa-php', 'PHP', 'Backend & API REST'],
                ['fa-solid fa-database', 'SQL / MySQL', 'Conception, Requêtes, Procédures'],
                ['fa-solid fa-leaf', 'MongoDB', 'NoSQL, Collections, Agrégation'],
                ['fa-solid fa-diagram-project', 'UML', 'Modélisation & Diagrammes'],
                ['fa-brands fa-git-alt', 'Git / GitHub', 'Versionning & Collaboration'],
                ['fa-solid fa-mobile-screen', 'Responsive Design', 'Mobile First & Adaptive'],
            ];
            foreach ($skills as $s): ?>
                <div class="skill-card">
                    <div class="skill-icon"><i class="<?= e($s[0]) ?>"></i></div>
                    <div class="skill-info"><h3><?= e($s[1]) ?></h3><p><?= e($s[2]) ?></p></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="projects" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Projets Réalisés</h2>
            <p>Une sélection de mes travaux récents</p>
        </div>
        <div class="projects-grid">
            <?php foreach ($projects as $p): ?>
                <div class="project-card">
                    <img src="<?= e($p[3]) ?>" alt="<?= e($p[0]) ?>" class="project-img">
                    <div class="project-content">
                        <h3 class="project-title"><?= e($p[0]) ?></h3>
                        <p class="project-desc"><?= e($p[1]) ?></p>
                        <?= tags($p[2]) ?>
                        <div class="td-actions">
                            <?php if (!empty($p[5])): ?>
                                <a href="<?= e($p[5]) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Voir le projet
                                </a>
                            <?php endif; ?>
                            <a href="<?= e($p[4]) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
                                <i class="fa-brands fa-github"></i> Voir sur GitHub
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="mini-projets" class="section section-alt">
    <div class="container">
        <div class="section-title">
            <h2>Mini-projets & Documentations</h2>
            <p>Documents techniques, analyses UML et rapports</p>
        </div>
        <div class="projects-grid">
            <?php foreach ($miniProjects as $m): ?>
                <div class="project-card">
                    <div class="card-banner" style="height:160px;"><i class="fa-solid <?= e($m[3]) ?>"></i></div>
                    <div class="project-content">
                        <span class="badge"><i class="fa-solid <?= e($m[2]) ?>"></i> <?= e($m[1]) ?></span>
                        <h3 class="project-title"><?= e($m[0]) ?></h3>
                        <p class="project-desc"><?= e($m[4]) ?></p>
                        <?= tags($m[5]) ?>
                        <?php if ($m[6]): ?>
                            <?= docButtons($m[6]) ?>
                        <?php else: ?>
                            <div class="td-actions">
                                <span class="btn btn-secondary btn-sm btn-disabled"><i class="fa-solid fa-clock"></i> En cours de rédaction</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="td" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Mes TD & Travaux Pratiques</h2>
            <p>Consultez et téléchargez mes travaux académiques, classés par domaine</p>
        </div>
        <div class="filters" id="filters">
            <button class="filter-btn active" data-filter="all">
                <i class="fa-solid fa-layer-group"></i> Tous <span class="filter-count"><?= $totalDocs ?></span>
            </button>
            <?php foreach ($categories as $c): ?>
                <button class="filter-btn" data-filter="<?= e($c['id']) ?>">
                    <i class="fa-solid <?= e($c['icon']) ?>"></i> <?= e($c['name']) ?>
                    <span class="filter-count"><?= count($c['items']) ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($categories as $c): ?>
            <div class="cat-block" data-cat="<?= e($c['id']) ?>">
                <div class="cat-head">
                    <div class="cat-icon"><i class="fa-solid <?= e($c['icon']) ?>"></i></div>
                    <div>
                        <h3><?= e($c['name']) ?></h3>
                        <p><?= e($c['desc']) ?></p>
                    </div>
                </div>
                <div class="td-grid">
                    <?php foreach ($c['items'] as $it): ?>
                        <div class="td-card">
                            <div class="card-banner" style="height:150px;"><i class="<?= e($it[3]) ?>"></i></div>
                            <div class="td-body">
                                <div class="td-type"><?= e($it[1]) ?></div>
                                <h4 class="td-title"><?= e($it[0]) ?></h4>
                                <p class="td-desc"><?= e($it[2]) ?></p>
                                <?= tags($it[4]) ?>
                                <?= docButtons($it[5], $it[6] ?? null) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="timeline" class="section section-alt">
    <div class="container">
        <div class="section-title">
            <h2>Parcours & Formation</h2>
            <p>Mon cheminement académique et mes étapes d'apprentissage</p>
        </div>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date">2024 — Présent</div>
                    <h3 class="timeline-title">Formation en Développement Digital</h3>
                    <p class="timeline-subtitle">Spécialisation Développement Web & Mobile</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date">2025</div>
                    <h3 class="timeline-title">Certificat en Développement Digital</h3>
                    <p class="timeline-subtitle">Centre Digital Solicode — Tanger</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date">2023 — 2024</div>
                    <h3 class="timeline-title">Baccalauréat Scientifique</h3>
                    <p class="timeline-subtitle">Option Sciences Physiques — Mention Bien</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Me Contacter</h2>
            <p>Un projet, une question ou une opportunité ? N'hésitez pas à me laisser un message.</p>
        </div>
        <div class="contact-card-wrapper">
            <div>
                <h3 style="font-size:1.5rem;font-weight:700;">Restons en contact</h3>
                <p style="color:var(--text-muted);margin-top:.5rem;">
                    Je suis disponible pour toute opportunité de stage ou de collaboration académique.
                </p>
                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div><div class="contact-label">Email</div><div class="contact-value">contact@mariamtahayekt.dev</div></div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="fa-brands fa-github"></i></div>
                        <div><div class="contact-label">GitHub</div><div class="contact-value">github.com/mariamtahayekt</div></div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="fa-brands fa-linkedin-in"></i></div>
                        <div><div class="contact-label">LinkedIn</div><div class="contact-value">linkedin.com/in/mariamtahayekt</div></div>
                    </div>
                </div>
            </div>
            <form onsubmit="event.preventDefault(); alert('Message envoyé avec succès!');">
                <div class="form-group">
                    <label class="form-label">Nom complet</label>
                    <input type="text" class="form-control" placeholder="Votre nom" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Adresse email</label>
                    <input type="email" class="form-control" placeholder="votre@email.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" placeholder="Votre message..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    <i class="fa-solid fa-paper-plane"></i> Envoyer
                </button>
            </form>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <p>© 2026 Mariam Tahayekt — Tous droits réservés.</p>
    </div>
</footer>

<script>
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const navLinks = document.getElementById('navLinks');

function setMenuIcon(open) {
    const icon = mobileMenuBtn.querySelector('i');
    icon.classList.toggle('fa-xmark', open);
    icon.classList.toggle('fa-bars', !open);
}

mobileMenuBtn.addEventListener('click', () => {
    navLinks.classList.toggle('active');
    setMenuIcon(navLinks.classList.contains('active'));
});

document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('active');
        setMenuIcon(false);
    });
});

const filterButtons = document.querySelectorAll('.filter-btn');
const catBlocks = document.querySelectorAll('.cat-block');

filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        filterButtons.forEach(button => button.classList.toggle('active', button === btn));
        catBlocks.forEach(block => {
            block.classList.toggle('hidden', filter !== 'all' && block.dataset.cat !== filter);
        });
    });
});
</script>

<script>
(() => {
  const all = s => document.querySelectorAll(s);
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const bar = document.getElementById('progress');
  const sections = all('section[id]');
  const onScroll = () => {
    bar.style.transform = `scaleX(${scrollY / (document.documentElement.scrollHeight - innerHeight || 1)})`;
    let id = '';
    sections.forEach(s => { if (s.getBoundingClientRect().top < 140) id = s.id; });
    all('.nav-links a').forEach(a => a.classList.toggle('on', a.hash === '#' + id));
  };
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (calm) return;

  const count = el => {
    const [, num, suffix] = el.textContent.trim().match(/^(\d+)(.*)$/) || [];
    if (!num) return;
    const start = performance.now();
    const step = now => {
      const p = Math.max(0, Math.min((now - start) / 1400, 1));
      el.textContent = String(Math.round(num * p)).padStart(num.length, '0') + suffix;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  const io = new IntersectionObserver(entries => entries.filter(e => e.isIntersecting).forEach((e, i) => {
    const el = e.target;
    el.style.animationDelay = i * 90 + 'ms';
    el.classList.add('in');
    el.addEventListener('animationend', ev => {
      if (ev.target === el) { el.classList.remove('rv', 'in'); el.style.animationDelay = ''; }
    });
    el.querySelectorAll('.stat-number').forEach(count);
    io.unobserve(el);
  }), { threshold: .1 });
  all('.section-title,.about-text,.stat-card,.skill-card,.project-card,.td-card,.cat-head,.timeline-item,.contact-card-wrapper')
    .forEach(el => { el.classList.add('rv'); io.observe(el); });

  all('.project-card,.td-card').forEach(c => {
    c.addEventListener('pointermove', e => {
      const r = c.getBoundingClientRect();
      c.style.setProperty('--ry', ((e.clientX - r.left) / r.width - .5) * 8 + 'deg');
      c.style.setProperty('--rx', (.5 - (e.clientY - r.top) / r.height) * 8 + 'deg');
    });
    c.addEventListener('pointerleave', () => c.removeAttribute('style'));
  });

  const sub = document.querySelector('.hero-subtitle');
  const words = [sub.textContent.trim(), 'Développeuse React', 'Passionnée par le design UI/UX'];
  let w = 0, n = words[0].length, dir = -1;
  const type = () => {
    n += dir;
    sub.textContent = words[w].slice(0, n);
    let wait = dir > 0 ? 70 : 35;
    if (dir > 0 && n === words[w].length) { dir = -1; wait = 2000; }
    else if (n === 0) { dir = 1; w = (w + 1) % words.length; }
    setTimeout(type, wait);
  };
  setTimeout(type, 2500);
})();
</script>
</body>
</html>
