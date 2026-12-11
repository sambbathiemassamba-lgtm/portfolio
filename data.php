<?php
// Toutes les données viennent du CV. Les valeurs null/vides sont à compléter.
$defaults = [
  'name' => 'Bathie Massamba Samb',
  'title' => '�Etudiant en BTS SIO option SLAM',
  'tagline' => 'Développement web, applications métiers et bases de données.',
  'city' => 'Dunkerque, France',
  'email' => 'sambbathiemassamba@gmail.com',
  'phone' => '06 78 37 12 34',
  'linkedin' => 'https://www.linkedin.com/in/bathie-massamba',
  'github' => null,                 // ex. 'https://github.com/votre-pseudo'
  'photo' =>  'assets/images/profile.jpeg',                  // ex. 'assets/images/profile.jpg'
  'cv' => 'assets/documents/cv.pdf',
  'about' => [
    "Étudiant en deuxième année de BTS Services informatiques aux organisations (SIO), option Solutions logicielles et applications métiers (SLAM), au lycée Jean Bart à Dunkerque.",
    "Intéressé par la conception d'applications, le développement web et les bases de données, je souhaite poursuivre ma formation universitaire au Québec pour approfondir l'informatique et le génie logiciel.",
  ],
  'langues' => ['Français' => 'langue de travail et d’études', 'Anglais' => 'niveau intermédiaire, compréhension écrite et orale'],
  'qualites' => ['Esprit d’équipe', 'Rigueur', 'Raisonnement logique', 'Capacité d’adaptation'],
  'parcours' => [
    ['Depuis sept. 2025', 'BTS SIO, option SLAM', 'Lycée Jean Bart, Dunkerque', 'Formation bac+2 : conception, développement et maintenance de solutions numériques pour les organisations.'],
    ['Janvier 2026', 'Hackathon de 24 heures', 'Digital Factory, Grande-Synthe', "Développement front-end d'une application web de mise en relation entre seniors et bénévoles."],
    ['Mai – juin 2026', 'Stage en développement full stack', 'Digital Factory, Dunkerque', "Site de commerce électronique, au sein d'une équipe de cinq développeurs."],
  ],
  'skills' => [
    'Programmation et web' => ['Python', 'PHP', 'Java', 'JavaScript', 'HTML', 'CSS'],
    'Bases de données' => ['SQL', 'MySQL', 'SQLite', 'Modélisation MCD', 'Bases relationnelles'],
    'Outils et méthodes' => ['Git', 'GitHub', 'Agile (Scrum)'],
    'Systèmes et réseaux' => ['Machines virtuelles', 'Listes de contrôle d’accès (ACL)', 'Gestion des droits'],
  ],
  'projects' => [
    ['kind' => 'Projet de stage', 'title' => 'Site de commerce électronique', 'meta' => 'Digital Factory, Dunkerque · mai – juin 2026',
     'text' => "Fonctionnalités front-end et back-end, intégration avec une base de données, en équipe de cinq développeurs.",
     'tags' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'SQL', 'MySQL', 'Git'], 'link' => 'https://www.wakaroma.com',
     'objectif' => "Réaliser un site de commerce électronique au sein d'une équipe de cinq développeurs.",
     'features' => ['Fonctionnalités front-end', 'Fonctionnalités back-end', 'Intégration avec une base de données']],
    //['kind' => 'Projet personnel', 'title' => null, 'meta' => '', 'text' => 'Aucun projet personnel mentionné dans le CV pour le moment.', 'tags' => [], 'link' => null, 'objectif' => null, 'features' => []],
    [
    'kind' => 'Projet personnel',
    'title' => 'Plateforme de suivi aéronautique',
    'meta' => 'Développement web Aviation',
    'text' => 'Conception et développement d’un site web dédié à l’aviation permettant aux passionnés de consulter et rechercher des avions, de créer un compte utilisateur et d’échanger avec la communauté.',
    'tags' => [
        'PHP',
        'HTML',
        'CSS',
        'Bootstrap',
        'Base de données',
        'Authentification',
        'Aviation'
        ],
        'link' => null,
        'objectif' => 'Créer une plateforme interactive autour de l’aviation afin de faciliter la recherche d’avions et les échanges entre passionnés.',
        'features' => [
            'Inscription et création de compte utilisateur',
            'Connexion et authentification',
            'Recherche d’avions',
            'Consultation des informations sur les avions',
            'Ajout et publication de commentaires',
        ]
    ],
    
    ['kind' => 'Projet scolaire', 'title' => 'Hackathon de 24 heures', 'meta' => 'Digital Factory, Grande-Synthe · janvier 2026',
     'text' => "Conception en équipe d'une application web de mise en relation entre seniors et bénévoles ; développement de l'interface.",
     'tags' => ['HTML', 'CSS', 'JavaScript'], 'link' => null ,
     'objectif' => 'Faciliter la mise en relation entre seniors et bénévoles.',
     'features' => ['Conception en équipe en 24 heures', "Développement de l'interface (HTML, CSS, JavaScript, PHP)"]],
  ],
  // Veille : à compléter. Exemple de ligne sujet : ['Titre du sujet', 'Courte description']
  'veille' => ['sujets' => [], 'sources' => []],   // sources : ['Nom de la source', 'https://…']
  // Certifications : name, issuer, date, link sont à renseigner (PIX et Cisco figurent sur votre schéma, pas dans le CV).
  'certifs' => [
    ['name' => 'PIX', 'issuer' => 'Pix', 'date' => 'le 20/03/2026', 'link' => 'assets/documents/certification-pix-20260320.pdf'],
    ['name' => 'Cisco', 'issuer' => 'Cisco Networking Academy', 'date' => '07 Decembre 2025', 'link' => 'assets/documents/Introduction_to_Cybersecurity_certificate_bathie-samb-sio-jeanbart-fr_5b612500-c0a8-4285-b4f1-10162938e663.pdf'],
  ],
  // Outils cités dans le CV. 'link' = null tant que l'URL n'existe pas.
  'tools' => [
    ['name' => 'LinkedIn', 'link' => 'https://www.linkedin.com/in/bathie-massamba'],
    ['name' => 'GitHub', 'link' => null],
  ],
];

// Les modifications enregistrées depuis l'administration remplacent les valeurs par défaut.
$savedFile = __DIR__ . '/site-data.json';
if (is_file($savedFile)) {
    $saved = json_decode((string) file_get_contents($savedFile), true);
    if (is_array($saved)) {
        $defaults = array_replace_recursive($defaults, $saved);
    }
}
return $defaults;
