<?php $d = bathie_portfolio_data(); ?>

<footer class="footer">
  <p><strong><?php echo esc_html($d['name']); ?></strong> · <?php echo esc_html($d['title']); ?></p>
  <p><a href="#accueil">Retour en haut</a> · <a href="#contact">Contact</a></p>
  <p>© <?php echo esc_html(date('Y')); ?> <?php echo esc_html($d['name']); ?></p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
