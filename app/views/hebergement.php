<section>
  <p class="surtitre">Hébergements</p>
  <h1>Choisissez votre zone</h1>
  <p class="chapo">Chaque zone a son ambiance. Cliquez sur une zone pour voir le détail et les tarifs.</p>

  <div class="grille grille-2">
    <?php foreach ($zones as $zone) : ?>
      <article class="carte">
        <span class="etiquette <?= $zone['classe'] ?>"><?= $zone['nom'] ?></span>
        <h3><?= $zone['titre'] ?></h3>
        <p><?= $zone['texte'] ?></p>
        <p class="prix">À partir de <?= $zone['prix'] ?> € la nuit</p>
        <a class="btn btn-secondary lien-zone" href="/camping_td22/public/index.php?page=<?= $zone['page'] ?>">
          Voir la <?= strtolower($zone['nom']) ?>
        </a>
      </article>
    <?php endforeach; ?>
  </div>
</section>
