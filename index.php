<?php
$d = bathie_portfolio_data();
get_header();

?>
<main id="main">
<section id="accueil" class="container hero">
  <div class="hero-text">
    <p class="kicker"><?= bathie_e($d['city']) ?></p>
    <h1><?= bathie_e($d['name']) ?></h1>
    <p class="lead"><?= bathie_e($d['title']) ?></p>
    <p class="muted"><?= bathie_e($d['tagline']) ?></p>
    <div class="actions">
      <a class="btn btn-dark" href="#contact">Me contacter</a>
      <a class="btn btn-line" href="<?= bathie_u($d['cv']) ?>" target="_blank" rel="noopener">Voir mon CV</a>
      <a class="btn btn-text" href="<?= bathie_u($d['cv']) ?>" download>Télécharger (PDF)</a>
    </div>
    <ul class="quick" aria-label="Accès rapide"><?php foreach (['apropos' => 'À propos', 'competences' => 'Compétences', 'realisations' => 'Réalisations', 'veille' => 'Veille', 'certifications' => 'Certifications'] as $id => $l): ?><li><a href="#<?= $id ?>"><?= bathie_e($l) ?></a></li><?php endforeach; ?></ul>
  </div>
  <div class="photo">
    <?php if ($d['photo']): ?><img src="<?= bathie_u($d['photo']) ?>" alt="Portrait de <?= bathie_e($d['name']) ?>">
    <?php else: ?><span role="img" aria-label="Emplacement de la photo">BS</span><?php endif; ?>
  </div>
</section>

<section id="apropos" class="container section">
  <h2>À propos</h2>
  <div class="two">
    <div class="prose">
      <h3>Présentation</h3>
      <?php foreach ($d['about'] as $p): ?><p><?= bathie_e($p) ?></p><?php endforeach; ?>
      <h3>Langues</h3>
      <ul><?php foreach ($d['langues'] as $l => $n): ?><li><strong><?= bathie_e($l) ?></strong> : <?= bathie_e($n) ?></li><?php endforeach; ?></ul>
      <ul class="chips"><?php foreach ($d['qualites'] as $q): ?><li><?= bathie_e($q) ?></li><?php endforeach; ?></ul>
    </div>
    <div>
      <h3>Parcours</h3>
      <ol class="timeline">
        <?php foreach ($d['parcours'] as [$date, $t, $place, $txt]): ?>
        <li><span class="date"><?= bathie_e($date) ?></span><strong><?= bathie_e($t) ?></strong><span class="muted"><?= bathie_e($place) ?></span><span><?= bathie_e($txt) ?></span></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<section id="competences" class="container section">
  <h2>Compétences</h2>
  <h3>Compétences techniques</h3>
  <div class="cards four">
    <?php foreach ($d['skills'] as $cat => $items): ?>
    <article class="card"><h4><?= bathie_e($cat) ?></h4><ul class="chips"><?php foreach ($items as $it): ?><li><?= bathie_e($it) ?></li><?php endforeach; ?></ul></article>
    <?php endforeach; ?>
  </div>
  <h3 class="gap">Tableau de synthèse</h3>
  <div class="table-wrap"><table>
    <caption class="sr">Tableau de synthèse des compétences techniques</caption>
    <thead><tr><th scope="col">Domaine</th><th scope="col">Technologies et notions</th><th scope="col">Contexte (d’après le CV)</th></tr></thead>
    <tbody>
      <?php $ctx = ['Programmation et web' => 'Stage, hackathon, BTS SIO SLAM', 'Bases de données' => 'Stage (MySQL), BTS SIO SLAM', 'Outils et méthodes' => 'Stage (Git), travail en équipe', 'Systèmes et réseaux' => 'BTS SIO']; ?>
      <?php foreach ($d['skills'] as $cat => $items): ?>
      <tr><th scope="row"><?= bathie_e($cat) ?></th><td><?= bathie_e(implode(', ', $items)) ?></td><td><?= bathie_e($ctx[$cat] ?? '') ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
</section>

<section id="realisations" class="container section">
  <h2>Réalisations</h2>
  <div class="cards">
    <?php foreach ($d['projects'] as $pr): if (empty($pr['title'])) { continue; } ?>
    <article class="card project-card">
      <p class="kicker"><?= bathie_e($pr['kind']) ?></p>
      <?php if ($pr['title']): ?><h4><?= bathie_e($pr['title']) ?></h4><p class="muted small"><?= bathie_e($pr['meta']) ?></p><?php endif; ?>
      <p><?= bathie_e($pr['text']) ?></p>
      <?php if ($pr['objectif']): ?><p><strong>Objectif :</strong> <?= bathie_e($pr['objectif']) ?></p><?php endif; ?>
      <?php if ($pr['features']): ?><details><summary>Principales fonctionnalités</summary><ul><?php foreach ($pr['features'] as $f): ?><li><?= bathie_e($f) ?></li><?php endforeach; ?></ul></details><?php endif; ?>
      <?php if ($pr['tags']): ?><ul class="chips"><?php foreach ($pr['tags'] as $t): ?><li><?= bathie_e($t) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <?php if ($pr['link']): ?><a href="<?= bathie_u($pr['link'])?>" target="_blank" rel="noopener">Voir le projet</a><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
  <p class="section-note">Chaque projet présente les informations disponibles dans mon parcours. D’autres réalisations pourront être ajoutées au fil de mon expérience.</p>
</section>

<section id="veille" class="container section">
  <h2>Veille technologique</h2>
  <div class="two">
    <div><h3>Sujets</h3>
      <?php if ($d['veille']['sujets']): ?><ul class="plain"><?php foreach ($d['veille']['sujets'] as [$t, $desc]): ?><li><strong><?= bathie_e($t) ?></strong><br><span class="muted"><?= bathie_e($desc) ?></span></li><?php endforeach; ?></ul>
      <?php else: ?><p class="todo-box">Sujets à renseigner dans <code>data.php</code>. Le CV mentionne un intérêt pour la veille technologique, sans préciser de sujet.</p><?php endif; ?></div>
    <div><h3>Sources</h3>
      <?php if ($d['veille']['sources']): ?><ul class="plain"><?php foreach ($d['veille']['sources'] as [$n, $u]): ?><li><a href="<?= bathie_u($u) ?>" target="_blank" rel="noopener"><?= bathie_e($n) ?></a></li><?php endforeach; ?></ul>
      <?php else: ?><p class="todo-box">Sources à renseigner dans <code>data.php</code> : aucune n’est citée dans le CV.</p><?php endif; ?></div>
  </div>
</section>

<section id="certifications" class="container section">
  <h2>Certifications</h2>
  <div class="cards two-col">
    <?php foreach ($d['certifs'] as $c): $ok = $c['issuer'] || $c['date'] || $c['link']; ?>
    <div class="card <?= $ok ? '' : 'todo' ?>"><h4><?= bathie_e($c['name']) ?></h4>
      <?php if ($ok): ?><p><?= bathie_e($c['issuer']) ?><?= $c['date'] ? ' · ' . bathie_e($c['date']) : '' ?></p><?php if ($c['link']): ?><a href="<?= bathie_u($c['link'])?>" target="_blank" rel="noopener">Vérifier la certification</a><?php endif; ?>
      <?php else: ?><p class="muted">Organisme, date et justificatif à renseigner : aucune certification n’est mentionnée dans le CV.</p><?php endif; ?></div>
    <?php endforeach; ?>
  </div>
</section>

<section id="outils" class="container section">
  <h2>Outils professionnels</h2>
  <ul class="tools">
    <?php foreach ($d['tools'] as $t): ?>
    <li><?php if ($t['link']): ?><a class="tool" href="<?= bathie_u($t['link']) ?>" target="_blank" rel="noopener"><span class="ico" aria-hidden="true"><?= bathie_e((function_exists('mb_substr') ? mb_substr($t['name'], 0, 1, 'UTF-8') : substr($t['name'], 0, 1))) ?></span><?= bathie_e($t['name']) ?></a>
      <?php else: ?><span class="tool off" title="Lien non disponible"><span class="ico" aria-hidden="true"><?= bathie_e((function_exists('mb_substr') ? mb_substr($t['name'], 0, 1, 'UTF-8') : substr($t['name'], 0, 1))) ?></span><?= bathie_e($t['name']) ?></span><?php endif; ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<section id="contact" class="container section">
  <h2>Contact</h2>
  <div class="two">
    <ul class="contact-list">
      <li><span class="kicker">E-mail</span><a href="mailto:<?= bathie_e($d['email']) ?>"><?= bathie_e($d['email']) ?></a></li>
      <li><span class="kicker">Téléphone</span><a href="tel:+33<?= bathie_e(substr(str_replace(' ', '', $d['phone']), 1)) ?>"><?= bathie_e($d['phone']) ?></a></li>
      <li><span class="kicker">LinkedIn</span><a href="<?= bathie_u($d['linkedin']) ?>" target="_blank" rel="noopener">linkedin.com/in/bathie-massamba</a></li>
    </ul>
  </div>
</section>
</main>
<?php get_footer(); ?>
