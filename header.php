<?php
$d = bathie_portfolio_data();
$theme_uri = get_template_directory_uri();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="<?php echo esc_attr('Portfolio de ' . $d['name'] . ', ' . $d['title']); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="skip">Aller au contenu</a>
<header class="topbar">
  <nav class="nav container" aria-label="Navigation principale">
    <a href="#accueil" class="brand">B. M. Samb</a>
    <button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu" aria-label="Ouvrir le menu">☰ <span>Menu</span></button>
    <ul id="menu" class="menu">
      <?php foreach (['apropos' => 'À propos', 'competences' => 'Compétences', 'realisations' => 'Réalisations', 'veille' => 'Veille', 'certifications' => 'Certifications', 'outils' => 'Outils', 'contact' => 'Contact'] as $id => $label): ?>
        <li><a href="#<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
</header>
