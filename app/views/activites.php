<section>
  <p class="surtitre">Activités</p>
  <h1>Les activités gratuites</h1>
  <p class="chapo">Tout ce qui est inclus dans votre séjour, sans supplément.</p>

  <div class="grille grille-3">
    <?php foreach ($activites as $activite) : ?>
      <article class="carte">
        <h3><?= $activite['titre'] ?></h3>
        <p><?= $activite['texte'] ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>