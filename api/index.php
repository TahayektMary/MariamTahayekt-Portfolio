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
            ['Atelier 5 — React', 'Application Web / Atelier',
             'WorldQuest : liste paginée des pays avec drapeaux, recherche et filtre par région (useEffect et Axios).',
             'fa-brands fa-react', ['React', 'useEffect', 'Axios'], 'https://atelier5-b01dea.gitlab.io/', 'https://gitlab.com/mariam-tahayekt/atelier5'],
            ['Atelier 6 — React', 'Application Web / Atelier',
             'PlanifyToDo : gestion de tâches avec ajout, modification, suppression, recherche et filtre par statut.',
             'fa-brands fa-react', ['React', 'useState', 'useRef'], 'https://planify-to-do-0ce05a.gitlab.io/', 'https://gitlab.com/mariam-tahayekt/planify-to-do'],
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
:root{--bg:#f7f5fb;--ink:#3f3a56;--muted:#77718f;--lav:#dcd5f5;--blush:#f8dbe3;--sage:#d6eadf;--sky:#d8e8f6;--accent:#7a6cc0;--line:#e9e5f4;--soft:0 18px 45px -25px rgba(90,75,150,.35)}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Plus Jakarta Sans',sans-serif}
html{scroll-behavior:smooth}
body{background:var(--bg);color:var(--ink);line-height:1.65;overflow-x:hidden}
h1,h2,h3,h4,.logo,.stat-number{font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;line-height:1.15}
#progress{position:fixed;top:0;left:0;width:100%;height:4px;background:#b3a6e6;transform-origin:0 0;transform:scaleX(0);z-index:2000}
.container{max-width:1080px;margin:auto;padding:0 1.5rem}
.section{padding:5rem 0}
.section-alt{background:#fff;border-radius:56px;margin:0 1rem}
.section-title{margin-bottom:2.8rem}
.section-title h2{font-size:clamp(2.2rem,5vw,3.4rem);font-style:italic}
.section-title p{color:var(--muted)}
.navbar{position:sticky;top:0;z-index:1000;background:#f7f5fbe8;backdrop-filter:blur(10px)}
.nav-container{display:flex;justify-content:space-between;align-items:center;min-height:72px}
.logo{font-size:1.4rem;color:var(--ink);text-decoration:none}.logo span{color:var(--accent)}
.nav-links{display:flex;gap:.3rem;list-style:none}
.nav-links a{display:block;padding:.45rem .85rem;border-radius:99px;color:var(--muted);text-decoration:none;font-weight:600;font-size:.9rem;transition:.3s}
.nav-links a:hover,.nav-links a.on{background:var(--lav);color:var(--ink)}
.mobile-toggle{display:none;border:0;background:none;font-size:1.4rem;color:var(--ink)}
.btn{display:inline-flex;align-items:center;gap:.5rem;padding:.8rem 1.5rem;border-radius:99px;border:1.5px solid transparent;font-weight:600;font-size:.92rem;text-decoration:none;cursor:pointer;transition:.3s}
.btn:hover{transform:translateY(-3px)}
.btn-primary{background:var(--ink);color:#fff}
.btn-secondary{background:#fff;border-color:var(--line);color:var(--ink)}
.btn-sm{padding:.45rem .9rem;font-size:.82rem}.btn-disabled{opacity:.6;pointer-events:none}
.badge{display:inline-flex;gap:.4rem;align-items:center;align-self:flex-start;background:var(--sage);padding:.3rem .9rem;border-radius:99px;font-size:.82rem;font-weight:600;margin-bottom:1rem}
.hero{padding:2rem 0 5rem}
.hero-grid{display:grid;grid-template-columns:.85fr 1.15fr;gap:4rem;align-items:center}
.hero-image-wrapper{order:-1;position:relative;display:flex;justify-content:center;isolation:isolate}
.hero-image-wrapper::before,.hero-image-wrapper::after{content:'';position:absolute;z-index:-1;border-radius:50%;animation:float 7s ease-in-out infinite}
.hero-image-wrapper::before{width:190px;height:190px;background:var(--blush);left:-15px;top:20px}
.hero-image-wrapper::after{width:150px;height:150px;background:var(--sage);right:-5px;bottom:-25px;animation-delay:-3s}
.hero-image-card{width:min(340px,82vw);height:460px;border-radius:999px 999px 32px 32px;overflow:hidden;border:12px solid #fff;background:var(--lav);box-shadow:var(--soft)}
.hero-image-card img,.project-img{width:100%;height:100%;object-fit:cover}
.hero-content>*{animation:up .8s both}
.hero-content h1{font-size:clamp(3rem,7vw,5.6rem);margin-bottom:.6rem}
.hero-subtitle{font-size:1.35rem;color:var(--accent);min-height:2.3em;font-weight:600}
.hero-description{color:var(--muted);max-width:500px;margin-bottom:2rem}
.hero-buttons,.social-links,.td-actions,.tech-tags,.filters{display:flex;flex-wrap:wrap;gap:.6rem}
.hero-buttons{margin-bottom:1.8rem}
.social-btn{width:44px;height:44px;display:grid;place-items:center;border-radius:50%;background:var(--sky);color:var(--ink);text-decoration:none;transition:.3s}
.social-btn:hover{background:var(--blush);transform:rotate(12deg)}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:3rem}
.about-text{font-family:'Plus Jakarta Sans',sans-serif;font-size:1.3rem}.about-text p{margin-bottom:1rem}.about-text p,.about-text strong{font-family:'Plus Jakarta Sans',sans-serif}
.stats-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.stat-card{padding:1.6rem;border-radius:36px;background:var(--blush)}
.stat-card:nth-child(2){background:var(--sage)}.stat-card:nth-child(3){background:var(--sky)}.stat-card:nth-child(4){background:var(--lav)}
.stat-number{font-size:2.8rem}.stat-label{font-size:.9rem}
.skills-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:1rem}
.skill-card{text-align:center;padding:1.8rem 1rem;border-radius:999px 999px 28px 28px;background:var(--bg);transition:.35s}
.skill-card:hover{background:var(--lav);transform:translateY(-10px)}
.skill-icon{width:64px;height:64px;margin:0 auto 1rem;border-radius:50%;background:#fff;display:grid;place-items:center;font-size:1.7rem;color:var(--accent)}
.skill-info p{font-size:.8rem;color:var(--muted)}
.projects-grid{display:grid;gap:2rem}
.project-card{display:grid;grid-template-columns:1fr 1fr;background:#fff;border-radius:40px;padding:1rem;box-shadow:var(--soft);border:1px solid var(--line)}
.section-alt .project-card{background:var(--bg);box-shadow:none}
.project-card:nth-child(even)>:first-child{order:2}
.project-img,.project-card .card-banner{min-height:270px;height:100%!important;border-radius:28px}
.project-content{padding:1.8rem;display:flex;flex-direction:column;justify-content:center}
.project-title{font-size:1.6rem;margin-bottom:.6rem}
.project-desc,.td-desc{color:var(--muted);font-size:.92rem;margin-bottom:1rem}
.tech-tags{margin-bottom:1.1rem}
.tag{font-size:.73rem;font-weight:600;padding:.2rem .7rem;border-radius:99px;border:1px solid var(--line)}
.card-banner{display:grid;place-items:center;background:var(--lav);color:var(--accent);font-size:3rem}
.filters{margin-bottom:3rem}
.filter-btn{padding:.55rem 1.1rem;border-radius:99px;border:1.5px solid var(--line);background:#fff;color:var(--ink);font-weight:600;font-size:.85rem;cursor:pointer;transition:.3s}
.filter-btn.active,.filter-btn:hover{background:var(--lav);border-color:var(--lav)}
.filter-count{margin-left:.3rem;opacity:.6}
.cat-block{margin-bottom:3rem}.cat-block.hidden{display:none}
.cat-head{display:flex;gap:1rem;align-items:center;margin-bottom:1.2rem}
.cat-head p{color:var(--muted);font-size:.9rem}
.cat-icon{width:52px;height:52px;flex-shrink:0;display:grid;place-items:center;border-radius:50%;background:var(--sage)}
.td-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,440px),1fr));gap:1rem}
.td-card{display:grid;grid-template-columns:auto 1fr;gap:1.2rem;padding:1.4rem;background:#fff;border:1px solid var(--line);border-radius:28px;transition:.3s}
.td-card:hover{transform:translateY(-5px);box-shadow:var(--soft)}
.td-card .card-banner{width:68px;height:68px!important;border-radius:22px;font-size:1.6rem}
.td-card:nth-child(3n+2) .card-banner{background:var(--blush)}.td-card:nth-child(3n) .card-banner{background:var(--sky)}
.td-type{font-size:.75rem;font-weight:600;color:var(--accent)}
.td-title{font-size:1.15rem;margin-bottom:.4rem}
.timeline{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem}
.timeline-content{height:100%;padding:1.8rem;border-radius:999px 999px 28px 28px;padding-top:3.5rem;text-align:center;background:var(--sky)}
.timeline-item:nth-child(2) .timeline-content{background:var(--blush)}.timeline-item:nth-child(3) .timeline-content{background:var(--sage)}
.timeline-date{font-weight:700;color:var(--accent)}.timeline-subtitle{font-size:.9rem;color:var(--muted)}
.timeline-dot{display:none}
.contact-card-wrapper{display:grid;grid-template-columns:1fr 1.1fr;gap:3rem;padding:2.5rem;border-radius:44px;background:var(--lav)}
.contact-info-list{display:grid;gap:1.2rem;margin-top:2rem}
.contact-info-item{display:flex;gap:1rem;align-items:center;overflow-wrap:anywhere}
.contact-icon{width:44px;height:44px;flex-shrink:0;display:grid;place-items:center;background:#fff;border-radius:50%}
.contact-label{font-size:.78rem;color:var(--muted)}.contact-value{font-weight:600}
.form-group{margin-bottom:1rem}.form-label{display:block;font-weight:600;font-size:.88rem;margin-bottom:.3rem}
.form-control{width:100%;padding:.85rem 1.1rem;border:2px solid transparent;border-radius:18px;background:#fff;color:var(--ink);outline:0}
.form-control:focus{border-color:var(--accent)}textarea.form-control{min-height:120px;resize:vertical}
footer{text-align:center;padding:2.5rem;color:var(--muted)}
.rv{opacity:0}.rv.in{animation:up .7s both}
@keyframes up{from{opacity:0;transform:translateY(35px)}to{opacity:1;transform:none}}
@keyframes float{50%{transform:translateY(-22px)}}
@media(max-width:992px){
.hero-grid,.about-grid,.contact-card-wrapper,.project-card{grid-template-columns:minmax(0,1fr)}
.project-card:nth-child(even)>:first-child{order:0}
.mobile-toggle{display:block}
.nav-links{display:none;position:absolute;top:72px;left:0;right:0;flex-direction:column;background:#fff;padding:1rem}
.nav-links.active{display:flex}}
@media(max-width:560px){.td-card{grid-template-columns:minmax(0,1fr)}.contact-card-wrapper{padding:1.4rem}.section-alt{margin:0;border-radius:32px}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}.rv{opacity:1}}

/* Police simple */
h1,h2,h3,h4,.logo,.stat-number,.about-text,.about-text p,.about-text strong{font-family:'Plus Jakarta Sans',sans-serif;font-style:normal}
.section-title h2{font-style:normal;font-weight:800}
.about-text{font-size:1.08rem}

/* Fond animé */
#bg{position:fixed;inset:0;width:100%;height:100%;z-index:-1;pointer-events:none;opacity:.28}
.section-alt{background:#ffffffc7}

/* Survol */
.btn{position:relative;overflow:hidden}
.btn::after{content:'';position:absolute;top:0;bottom:0;width:40%;left:-60%;transform:skewX(-20deg);background:#ffffff80;transition:left .5s}
.btn:hover::after{left:130%}
.project-card,.td-card,.stat-card,.skill-card{transition:transform .35s,box-shadow .35s,background .35s}
.project-card:hover,.td-card:hover{transform:translateY(-10px) scale(1.02);box-shadow:0 22px 45px -15px #8b78d599;border-color:var(--accent)}
.stat-card:hover{transform:rotate(-3deg) scale(1.07)}
.skill-card:hover{transform:translateY(-12px) scale(1.05)}
.skill-card:hover .skill-icon{animation:spin .7s}
.td-card:hover .card-banner,.project-card:hover .card-banner i{animation:wiggle .7s}
.project-img{transition:transform .5s}.project-card:hover .project-img{transform:scale(1.05)}
.hero-image-card{transition:transform .5s}.hero-image-card:hover{transform:scale(1.04) rotate(2deg)}
.tag{transition:.25s}.tag:hover{background:var(--blush);transform:translateY(-3px)}
@keyframes spin{to{transform:rotateY(360deg)}}
@keyframes wiggle{25%{transform:rotate(-12deg)}75%{transform:rotate(12deg)}}

/* Parcours : design d'origine */
.timeline{display:block;position:relative;max-width:800px;margin:auto}
.timeline::before{content:'';position:absolute;left:50%;top:0;bottom:0;width:2px;background:var(--line)}
.timeline-item{position:relative;width:50%;margin-bottom:2.5rem;padding-right:2.5rem}
.timeline-item:nth-child(even){margin-left:50%;padding:0 0 0 2.5rem}
.timeline-item .timeline-content,.timeline-item:nth-child(n) .timeline-content{height:auto;text-align:left;padding:1.5rem;border-radius:12px;background:#fff;border:1px solid var(--line)}
.timeline-dot{display:block;position:absolute;right:-7px;top:0;width:16px;height:16px;border-radius:50%;background:var(--accent);border:4px solid #fff}
.timeline-item:nth-child(even) .timeline-dot{right:auto;left:-7px}
@media(max-width:992px){.timeline::before{left:20px}.timeline-item,.timeline-item:nth-child(even){width:100%;margin-left:0;padding:0 0 0 3rem}.timeline-dot,.timeline-item:nth-child(even) .timeline-dot{left:13px;right:auto}}

/* Mode sombre */
#theme{width:40px;height:40px;border-radius:50%;border:1px solid var(--line);background:var(--lav);cursor:pointer;font-size:1.1rem;margin-left:auto;margin-right:.6rem;transition:transform .4s}
#theme:hover{transform:rotate(30deg) scale(1.1)}
:root.dark{--bg:#17152280;--ink:#eeeaff;--muted:#b3adca;--lav:#3b3461;--blush:#53303f;--sage:#27473b;--sky:#27405a;--accent:#b8a9ff;--line:#3a3654;color-scheme:dark}
:root.dark{background:#171522}
.dark body{background:transparent}
.dark .navbar{background:#171522e8}
.dark .section-alt{background:#211e31d9}
.dark :is(.project-card,.td-card,.btn-secondary,.filter-btn:not(.active),.form-control,.skill-icon,.contact-icon,.timeline-content,.nav-links.active){background:#2a2640!important;color:var(--ink)}
.dark .skill-card{background:#1b1929}
.dark .skill-card:hover{background:var(--lav)}
.dark .btn-primary{background:#b8a9ff;color:#171522}
.dark .hero-image-card,.dark .timeline-dot{border-color:#2a2640}
@media(prefers-reduced-motion:reduce){#bg{display:block}}
#lang{height:40px;min-width:44px;border-radius:99px;border:1px solid var(--line);background:var(--sky);color:var(--ink);font-weight:700;cursor:pointer;margin-right:.6rem}
</style>
</head>
<body>
<canvas id="bg" aria-hidden="true"></canvas>
<div id="progress"></div>

<nav class="navbar">
    <div class="container nav-container">
        <a href="#" class="logo"><i class="fa-solid fa-code"></i> Mariam<span>.dev</span></a>
        <button id="lang" type="button">FR</button>
<button id="theme" type="button">🌙</button>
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
                <a href="mailto:tahayektmariam@gmail.com" class="social-btn" aria-label="Email"><i class="fa-regular fa-envelope"></i></a>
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
    <div class="container cta">
        <h2>Have a project in mind?</h2>
        <button type="button" class="cta-btn" id="talkOpen">Let's Talk →</button>
    </div>
</section>

<dialog id="talk" aria-labelledby="talkTitle">
    <div class="talk-top">
        <button type="button" class="talk-x" id="talkClose" aria-label="Fermer">✕</button>
        <h3 id="talkTitle">Let's Connect</h3>
        <p>Un projet, un stage ou une question ? Écrivez-moi.</p>
        <button type="button" class="talk-box talk-mail" id="talkCopy">
            <small><i class="fa-solid fa-envelope"></i> EMAIL · cliquer pour copier</small>
            <span>tahayektmariam@gmail.com</span>
        </button>
        <div class="talk-two">
            <a class="talk-box" href="https://linkedin.com/in/mariamtahayekt" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in"></i>LinkedIn</a>
            <a class="talk-box" href="https://github.com/TahayektMary" target="_blank" rel="noopener"><i class="fa-brands fa-github"></i>GitHub</a>
        </div>
        <p class="talk-dot">Disponible pour de nouvelles opportunités</p>
    </div>
    <form id="talkForm">
        <div class="talk-two">
            <label>NOM<input name="name" placeholder="Votre nom" required></label>
            <label>EMAIL<input type="email" name="email" placeholder="vous@exemple.com" required></label>
        </div>
        <label>SUJET
            <select name="_subject" required>
                <option value="">Choisir un sujet</option>
                <option>Stage</option><option>Projet</option><option>Collaboration</option><option>Autre</option>
            </select>
        </label>
        <label>MESSAGE<textarea name="message" rows="4" placeholder="Parlez-moi de votre projet..." required></textarea></label>
        <button type="submit" class="talk-send"><i class="fa-solid fa-paper-plane"></i> Envoyer le message</button>
        <p id="talkStatus" role="status"></p>
    </form>
</dialog>

<style>
.cta{text-align:center}
.cta h2{font-size:clamp(2rem,6vw,3.4rem);margin-bottom:1.8rem}
.cta-btn{font:700 1.05rem 'Plus Jakarta Sans',sans-serif;padding:1rem 2.4rem;border:0;border-radius:99px;color:#fff;background:linear-gradient(110deg,#5b6fd6,#8b5cc7);cursor:pointer;transition:.3s}
.cta-btn:hover{transform:translateY(-4px) scale(1.04);box-shadow:0 18px 35px -12px #7a5fc8}
#talk{width:min(560px,94vw);max-height:92vh;margin:auto;padding:0;border:1px solid #ffffff22;border-radius:28px;background:#0e0e12;color:#eee;overflow:auto}
#talk[open]{animation:talkIn .35s ease}
#talk::backdrop{background:#000b;backdrop-filter:blur(6px)}
@keyframes talkIn{from{opacity:0;transform:translateY(40px) scale(.96)}}
.talk-top{position:relative;padding:2rem 1.6rem;background:linear-gradient(135deg,#1d2a52,#35204f)}
.talk-top p{color:#bdb8cf;margin:.4rem 0 1.2rem}
.talk-top h3{font-size:1.7rem}
.talk-x{position:absolute;top:14px;right:14px;width:38px;height:38px;border:0;border-radius:50%;background:#0005;color:#fff;cursor:pointer}
.talk-box{display:flex;flex-direction:column;align-items:center;gap:.4rem;padding:1rem;border:1px solid #ffffff22;border-radius:14px;background:#ffffff10;color:#eee;text-decoration:none;cursor:pointer;transition:.3s}
.talk-box:hover{background:#ffffff22;transform:translateY(-3px)}
.talk-mail{width:100%;align-items:flex-start;margin-bottom:1rem;text-align:left;overflow-wrap:anywhere}
.talk-mail small{color:#9fc0ff;font-weight:700}
.talk-two{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem}
.talk-top .talk-dot{margin:1.2rem 0 0;font-size:.85rem}
.talk-dot::before{content:'●';color:#22c55e;margin-right:.5rem}
#talkForm{display:grid;gap:1rem;padding:1.6rem}
#talkForm label{display:grid;gap:.4rem;font-size:.75rem;font-weight:700;color:#aaa}
#talkForm :is(input,select,textarea){width:100%;padding:.85rem 1rem;border:1px solid #ffffff1f;border-radius:14px;background:#1b1b20;color:#eee;font-size:1rem}
#talkForm :is(input,select,textarea):focus{outline:0;border-color:#5b8cff}
.talk-send{padding:1rem;border:1px solid #ffffff33;border-radius:14px;background:#222228;color:#fff;font-weight:700;cursor:pointer}
.talk-send:hover{background:#33333d}
#talkStatus{text-align:center;font-size:.9rem}
</style>

<script>
(() => {
  const $ = id => document.getElementById(id);
  const box = $('talk'), form = $('talkForm'), status = $('talkStatus');
  const mail = 'tahayektmariam@gmail.com';
  $('talkOpen').onclick = () => box.showModal();
  $('talkClose').onclick = () => box.close();
  box.addEventListener('click', e => { if (e.target === box) box.close(); });
  $('talkCopy').onclick = async () => {
    try { await navigator.clipboard.writeText(mail); status.textContent = tr('Email copié ✅'); } catch (e) {}
  };
  form.onsubmit = async e => {
    e.preventDefault();
    const send = form.querySelector('.talk-send');
    send.disabled = true;
    status.textContent = tr('Envoi en cours...');
    try {
      const res = await fetch('https://formsubmit.co/ajax/' + mail, {
        method: 'POST', headers: { Accept: 'application/json' }, body: new FormData(form)
      });
      const data = await res.json();
      if (!res.ok || String(data.success) !== 'true') throw new Error();
      status.textContent = tr('Message envoyé ✅');
      form.reset();
    } catch (err) {
      status.textContent = tr('Envoi impossible. Écrivez-moi à') + ' ' + mail;
    }
    send.disabled = false;
  };
})();
</script>

<footer>
    <div class="container">
        <p>© 2026 Mariam Tahayekt — Tous droits réservés.</p>
    </div>
</footer>
<script>
// Langue : anglais par défaut, français au choix
(() => {
  const D = {"Base de données": "Databases", "Conception de bases, SQL, procédures et fonctions MySQL": "Database design, SQL, MySQL procedures and functions", "TD 2 — Algorithmique & SQL": "Tutorial 2 — Algorithms & SQL", "Document PDF / TD": "PDF document / Tutorial", "Exercices pratiques sur la conception de bases de données et les requêtes SQL.": "Hands-on exercises on database design and SQL queries.", "Atelier 1 — Gestion de données": "Workshop 1 — Data management", "Document PDF / Atelier": "PDF document / Workshop", "Rapport de l’atelier consacré à la gestion de données : conception de la base et requêtes SQL.": "Data management workshop report: database design and SQL queries.", "Atelier 2 — Procédures & Fonctions MySQL": "Workshop 2 — MySQL Procedures & Functions", "Rapport sur la création et l’utilisation des procédures stockées et des fonctions en MySQL.": "Report on creating and using stored procedures and functions in MySQL.", "Procédures": "Procedures", "Atelier 3 — TechLearn": "Workshop 3 — TechLearn", "Rapport de l’atelier TechLearn : conception et réalisation de la base de données de la plateforme.": "TechLearn workshop report: designing and building the platform database.", "Atelier 4 — Cours MySQL": "Workshop 4 — MySQL course", "Rapport de l’atelier consacré aux cours et aux manipulations pratiques de MySQL.": "Workshop report on MySQL lessons and practice.", "Atelier 5 — Dossiers Fonciers": "Workshop 5 — Land records", "Rapport complet sur la gestion des dossiers fonciers et les opérations réalisées dans la base de données.": "Full report on land records management and database operations.", "Dossiers fonciers": "Land records", "Atelier 6 — Triggers MySQL": "Workshop 6 — MySQL Triggers", "Rapport pratique sur la création, la gestion et le test des déclencheurs (triggers) en MySQL.": "Practical report on creating, managing and testing MySQL triggers.", "Examen de fin de formation — Gestion des données (SQL)": "Final exam — Data management (SQL)", "Document PDF / Examen corrigé": "PDF document / Solved exam", "Correction de l’examen de fin de formation : conception de la base, requêtes SQL et justification des solutions.": "Final exam solution: database design, SQL queries and justification.", "Bases de données orientées documents avec MongoDB": "Document-oriented databases with MongoDB", "Atelier 1 — MongoDB": "Workshop 1 — MongoDB", "Rapport de l’atelier d’initiation à MongoDB : collections, documents et opérations CRUD.": "Introduction to MongoDB: collections, documents and CRUD operations.", "Atelier 2 — MongoDB": "Workshop 2 — MongoDB", "Rapport de l’atelier consacré aux requêtes avancées MongoDB : filtres, agrégations et manipulation des données.": "Advanced MongoDB queries: filters, aggregations and data handling.", "Agrégation": "Aggregation", "Atelier 3 — MongoDB": "Workshop 3 — MongoDB", "Rapport de l’atelier consacré à la manipulation des tableaux MongoDB : recherche, mise à jour, suppression et upsert.": "Working with MongoDB arrays: search, update, delete and upsert.", "Atelier 4 — MongoDB": "Workshop 4 — MongoDB", "Travaux pratiques consacrés à MongoDB.": "MongoDB practical work.", "Atelier 5 — MongoDB": "Workshop 5 — MongoDB", "Atelier 7 — EFF NoSQL": "Workshop 7 — NoSQL final assessment", "Évaluation de fin de formation portant sur les bases de données NoSQL.": "End-of-training assessment on NoSQL databases.", "Évaluation": "Assessment", "Gestion de projet": "Project management", "Planification, méthode PERT, Agile et Scrum": "Planning, PERT, Agile and Scrum", "Atelier-1 — Gestion de projet": "Workshop 1 — Project management", "Atelier pratique consacré à la gestion de projet, à la planification et à la réalisation des exercices.": "Practical workshop on project management and planning.", "Atelier-2 — Gestion de projet Agile": "Workshop 2 — Agile project management", "Agile et Scrum appliqués au projet Quick Annonce : questions de cours, User Stories, Product Backlog et Sprint.": "Agile and Scrum applied to Quick Annonce: course questions, user stories, product backlog and sprint.", "Gestion de versions et travail collaboratif": "Version control and teamwork", "Atelier-3 — Les bases de Git": "Workshop 3 — Git basics", "Création d’un dépôt, staging, commits, historique et gestion de plusieurs fichiers avec Git.": "Repositories, staging, commits, history and multiple files with Git.", "Ateliers JavaScript hébergés sur Vercel": "JavaScript workshops hosted on Vercel", "Atelier 1 — JavaScript": "Workshop 1 — JavaScript", "Application Web / Atelier": "Web app / Workshop", "Atelier pratique JavaScript, hébergé sur Vercel.": "JavaScript practical workshop, hosted on Vercel.", "Atelier 2 — JavaScript": "Workshop 2 — JavaScript", "Atelier 3 — JavaScript": "Workshop 3 — JavaScript", "Ateliers React publiés avec GitLab Pages": "React workshops published with GitLab Pages", "Atelier 1 — React": "Workshop 1 — React", "Premier atelier pratique React, publié en ligne.": "First React practical workshop, published online.", "Atelier 2 — React": "Workshop 2 — React", "Deuxième atelier pratique React, publié en ligne.": "Second React practical workshop, published online.", "Atelier 3 — React": "Workshop 3 — React", "Troisième atelier pratique React, publié en ligne.": "Third React practical workshop, published online.", "Atelier 4 — React": "Workshop 4 — React", "Préférences utilisateur : radio buttons, liste de villes dynamique, checkboxes avec useRef et récapitulatif.": "User preferences: radio buttons, dynamic city list, useRef checkboxes and summary.", "Maquettes, interfaces et expérience utilisateur": "Mockups, interfaces and user experience", "Travail Pratique / Figma": "Practical work / Figma", "Conception d’une interface utilisateur moderne avec Figma : maquettes, mise en page et expérience utilisateur.": "Modern UI design with Figma: mockups, layout and user experience.", "Maquette QuickAnnonces — UI/UX Design": "QuickAnnonces mockup — UI/UX Design", "Document PDF / Maquette": "PDF document / Mockup", "Maquettes de l’application QuickAnnonces : conception des interfaces, parcours utilisateur et expérience utilisateur.": "QuickAnnonces app mockups: interfaces, user journeys and user experience.", "Programmation avancée": "Advanced programming", "Programmation, logique avancée et développement logiciel": "Programming, advanced logic and software development", "Atelier 7 — Programmation avancée": "Workshop 7 — Advanced programming", "Rapport de l’atelier consacré aux notions et aux exercices de programmation avancée.": "Report on advanced programming concepts and exercises.", "Développement": "Development", "Atelier 6 — BackOffice": "Workshop 6 — BackOffice", "Travaux pratiques consacrés à la réalisation et à la gestion d’un espace BackOffice.": "Practical work on building and managing a back office.", "Présentations": "Presentations", "Ateliers de conception et de réalisation présentés en classe": "Design and build workshops presented in class", "Atelier-6 — Gestion des Stagiaires": "Workshop 6 — Trainee management", "Présentation de l’atelier consacré à la gestion des stagiaires : conception et réalisation.": "Presentation of the trainee management workshop: design and build.", "Gestion des stagiaires": "Trainee management", "Présentation": "Presentation", "Plateforme web dynamique de publication et de recherche de petites annonces en ligne.": "Dynamic web platform to post and search online classified ads.", "Portfolio Personnel": "Personal Portfolio", "Site vitrine professionnel moderne, performant et responsive.": "Modern, fast and responsive professional showcase site.", "Gestionnaire de Tâches": "Task Manager", "Application web interactive permettant la gestion de projets et la planification des tâches.": "Interactive web app to manage projects and plan tasks.", "Atelier UML — Agence Immobilière": "UML workshop — Real estate agency", "Conception et modélisation UML complète pour une application web de gestion immobilière.": "Complete UML design for a real estate management web app.", "Conception Web": "Web design", "Mini-Projet Application Web": "Web app mini project", "Application Web": "Web application", "Rapport technique et cahier des charges d’une application web dynamique.": "Technical report and specifications for a dynamic web app.", "Atelier-1 — Gestion de projet (source)": "Workshop 1 — Project management (source)", "Atelier / Gestion de projet": "Workshop / Project management", "Version PHP de l’atelier consacré à la gestion de projet, à la planification et aux exercices.": "PHP version of the project management and planning workshop.", "Télécharger": "Download", "Fermer": "Close", "Votre nom": "Your name", "vous@exemple.com": "you@example.com", "Parlez-moi de votre projet...": "Tell me about your project...", "Mariam Tahayekt — Développeuse Web & Digital": "Mariam Tahayekt — Web & Digital Developer", "À propos": "About", "Compétences": "Skills", "Projets": "Projects", "Mini-Projets": "Mini Projects", "Parcours": "Journey", "Disponible pour stage / projets": "Available for internships / projects", "Étudiante en Développement Digital": "Digital Development Student", "Passionnée par le développement web moderne, la création d’interfaces intuitives et la résolution de problèmes complexes à travers un code propre et efficace.": "Passionate about modern web development, intuitive interfaces and solving complex problems with clean, efficient code.", "Voir mes projets": "View my projects", "Télécharger mon CV": "Download my CV", "À Propos de moi": "About Me", "Découvrez mon profil, mon parcours et ma passion pour le web": "My profile, my journey and my passion for the web", "Actuellement étudiante en": "Currently studying", "Développement Digital": "Digital Development", ", je me spécialise dans le développement d'applications web modernes et réactives.": ", I specialise in building modern, responsive web applications.", "Curieuse et rigoureuse, j'accorde une grande importance à la qualité du code, à l'architecture logicielle et aux meilleures pratiques du secteur.": "Curious and thorough, I care about code quality, software architecture and industry best practices.", "Projets Réalisés": "Completed Projects", "Technologies Maîtrisées": "Technologies", "TD & Travaux Pratiques": "Tutorials & Practical Work", "Engagement & Passion": "Commitment & Passion", "Compétences Techniques": "Technical Skills", "Les technologies et outils que j'utilise au quotidien": "The technologies and tools I use every day", "Une sélection de mes travaux récents": "A selection of my recent work", "Voir le projet": "View project", "Voir sur GitHub": "View on GitHub", "Mini-projets & Documentations": "Mini Projects & Documentation", "Documents techniques, analyses UML et rapports": "Technical documents, UML analyses and reports", "En cours de rédaction": "Being written", "Mes TD & Travaux Pratiques": "My Tutorials & Practical Work", "Consultez et téléchargez mes travaux académiques, classés par domaine": "Browse and download my coursework, sorted by field", "Tous": "All", "Parcours & Formation": "Education & Journey", "Mon cheminement académique et mes étapes d'apprentissage": "My academic path and learning milestones", "2024 — Présent": "2024 — Present", "Formation en Développement Digital": "Digital Development Training", "Spécialisation Développement Web & Mobile": "Web & Mobile Development track", "Certificat en Développement Digital": "Digital Development Certificate", "Centre Digital Solicode — Tanger": "Solicode Digital Centre — Tangier", "Baccalauréat Scientifique": "Scientific Baccalaureate", "Option Sciences Physiques — Mention Bien": "Physical Sciences — with honours", "Un projet, un stage ou une question ? Écrivez-moi.": "A project, an internship or a question? Write to me.", "EMAIL · cliquer pour copier": "EMAIL · click to copy", "Disponible pour de nouvelles opportunités": "Available for new opportunities", "NOM": "NAME", "SUJET": "SUBJECT", "Choisir un sujet": "Choose a subject", "Stage": "Internship", "Projet": "Project", "Autre": "Other", "Envoyer le message": "Send message", "© 2026 Mariam Tahayekt — Tous droits réservés.": "© 2026 Mariam Tahayekt — All rights reserved.", "Email copié ✅": "Email copied ✅", "Envoi en cours...": "Sending...", "Message envoyé ✅": "Message sent ✅", "Envoi impossible. Écrivez-moi à": "Could not send. Write to me at", "Développeuse React": "React Developer", "Passionnée par le design UI/UX": "Passionate about UI/UX design", "Voir moins ▲": "Show less ▲", "Voir plus": "Show more"};
  let lang = 'en';
  try { lang = localStorage.getItem('lang') || 'en'; } catch (e) {}
  const norm = t => t.replace(/\s+/g, ' ').trim();
  window.tr = t => lang === 'en' && Object.hasOwn(D, norm(t)) ? D[norm(t)] : t;
  document.documentElement.lang = lang;
  if (lang === 'en') {
    const walk = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    let n;
    while ((n = walk.nextNode())) {
      if (n.parentElement.closest('script,style')) continue;
      const k = norm(n.nodeValue);
      if (Object.hasOwn(D, k)) n.nodeValue = n.nodeValue.match(/^\s*/)[0] + D[k] + n.nodeValue.match(/\s*$/)[0];
    }
    document.querySelectorAll('[placeholder],[aria-label]').forEach(el => ['placeholder', 'aria-label'].forEach(a => {
      if (el.hasAttribute(a)) el.setAttribute(a, tr(el.getAttribute(a)));
    }));
    document.title = tr(document.title);
  }
  const b = document.getElementById('lang');
  b.textContent = lang === 'en' ? 'FR' : 'EN';
  b.onclick = () => {
    try { localStorage.setItem('lang', lang === 'en' ? 'fr' : 'en'); } catch (e) {}
    location.reload();
  };
})();
</script>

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
  const words = [sub.textContent.trim(), tr('Développeuse React'), tr('Passionnée par le design UI/UX')];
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
<script>
(() => {
  const root = document.documentElement, btn = document.getElementById('theme');
  const apply = dark => {
    root.classList.toggle('dark', dark);
    btn.textContent = dark ? '☀️' : '🌙';
    btn.setAttribute('aria-label', dark ? 'Activer le mode clair' : 'Activer le mode sombre');
  };
  let saved;
  try { saved = localStorage.getItem('theme'); } catch (e) {}
  apply(saved ? saved === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches);
  btn.onclick = () => {
    const dark = !root.classList.contains('dark');
    apply(dark);
    try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
  };

  // Bulles et lignes animées en arrière-plan
  const c = document.getElementById('bg'), x = c.getContext('2d');
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const mouse = { x: -999, y: -999 };
  let dots = [];
  const resize = () => {
    c.width = innerWidth; c.height = innerHeight;
    dots = Array.from({ length: Math.min(70, innerWidth / 18 | 0) }, (_, i) => ({
      x: Math.random() * c.width, y: Math.random() * c.height,
      vx: Math.random() - .5, vy: Math.random() - .5,
      r: i % 9 ? 3 + Math.random() * 4 : 25 + Math.random() * 30,
      h: [255, 340, 150, 205][i % 4]
    }));
    if (calm) draw();
  };
  const draw = () => {
    x.clearRect(0, 0, c.width, c.height);
    dots.forEach((d, i) => {
      if (!calm) { d.x += d.vx; d.y += d.vy; }
      if (d.x < 0 || d.x > c.width) d.vx *= -1;
      if (d.y < 0 || d.y > c.height) d.vy *= -1;
      x.fillStyle = `hsla(${d.h},75%,68%,${d.r > 20 ? .22 : .6})`;
      x.beginPath(); x.arc(d.x, d.y, d.r, 0, 7); x.fill();
      for (const o of [...dots.slice(i + 1), mouse]) {
        const dist = Math.hypot(d.x - o.x, d.y - o.y);
        if (dist < 130) {
          x.strokeStyle = `hsla(255,60%,68%,${.45 * (1 - dist / 130)})`;
          x.beginPath(); x.moveTo(d.x, d.y); x.lineTo(o.x, o.y); x.stroke();
        }
      }
    });
    if (!calm) requestAnimationFrame(draw);
  };
  addEventListener('pointermove', e => { mouse.x = e.clientX; mouse.y = e.clientY; });
  addEventListener('resize', resize);
  resize();
  if (!calm) draw();
})();
</script>
<!-- Voir plus : 2 ateliers par module -->
<style>
.td-card[hidden]{display:none!important}
.more-btn{display:block;margin:1rem auto 0}
</style>
<script>
document.querySelectorAll('.td-grid').forEach(grid => {
  const extra = [...grid.querySelectorAll('.td-card')].slice(2);
  if (!extra.length) return;
  const btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'btn btn-secondary btn-sm more-btn';
  let open = false;
  const show = () => {
    extra.forEach(card => card.hidden = !open);
    btn.textContent = open ? tr('Voir moins ▲') : `${tr('Voir plus')} (${extra.length}) ▼`;
  };
  btn.onclick = () => { open = !open; show(); };
  grid.after(btn);
  show();
});
</script>
<style>
#talk{scrollbar-width:none;-ms-overflow-style:none}
#talk::-webkit-scrollbar{display:none}
</style>
</body>
</html>
