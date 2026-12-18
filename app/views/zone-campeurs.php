<section class="hero">
  <div class="hero-texte">
    <p class="surtitre">Hébergement</p>
    <span class="etiquette zone-campeurs">Zone campeurs</span>
    <h1>Tentes et caravanes sous les tilleuls</h1>
    <p class="chapo">
      Des emplacements larges et ombragés, au calme, à deux pas des sanitaires
      et de la piscine.
    </p>
    <a class="btn btn-primary" href="/camping_td22/public/index.php?page=reservation">
      Réserver un emplacement
    </a>
  </div>

  <!-- Remplacez ce bloc par : <img class="photo" src="..." alt="Description de la photo"> -->
  <div class="photo photo-vide" role="img" aria-label="Photo de la zone campeurs à venir"></div>
</section>

<section class="section">
  <p class="surtitre">Emplacements</p>
  <h2>Choisissez votre emplacement</h2>

  <div class="grille grille-3">
    <?php foreach ($emplacements as $emplacement) : ?>
      <article class="carte carte-zone bord-campeurs">
        <h3><?= $emplacement['titre'] ?></h3>
        <ul class="caracteristiques">
          <li><?= $emplacement['surface'] ?></li>
          <li><?= $emplacement['capacite'] ?></li>
        </ul>
        <p><?= $emplacement['detail'] ?></p>
        <p class="prix">À partir de <?= $emplacement['prix'] ?> € la nuit</p>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section">
  <p class="surtitre">Équipements</p>
  <h2>Sur place</h2>

  <ul class="liste-equipements">
    <?php foreach ($equipements as $equipement) : ?>
      <li><?= $equipement ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="section infos">
  <div>
    <p class="surtitre">Infos pratiques</p>
    <ul class="liste-infos">
      <?php foreach ($infos as $info) : ?>
        <li><?= $info ?></li>
      <?php endforeach; ?>
    </ul>
  </div>

  <div>
    <p class="surtitre">Où se trouve la zone ?</p>
    <p>Au nord du camping, entre l'aire de jeux et la piscine.</p>
    <a class="btn btn-secondary" href="/camping_td22/public/index.php?page=localisation">
      Voir le plan du camping
    </a>
  </div>
</section>
