<section class="hero">
  <div class="hero-texte">
    <p class="surtitre">Hébergement</p>
    <span class="etiquette zone-famille">Zone famille</span>
    <h1>Chalets et mobil-homes pour toute la famille</h1>
    <p class="chapo">
      De 4 à 6 personnes, avec terrasse et cuisine équipée, à côté de l'aire
      de jeux et de la piscine.
    </p>
    <a class="btn btn-primary" href="/camping_td22/public/index.php?page=reservation">
      Réserver un hébergement
    </a>
  </div>

  <!-- Remplacez ce bloc par : <img class="photo" src="..." alt="Description de la photo"> -->
  <div class="photo photo-vide" role="img" aria-label="Photo de la zone famille à venir"></div>
</section>

<section class="section">
  <p class="surtitre">Locations</p>
  <h2>Nos hébergements</h2>

  <div class="grille grille-3">
    <?php foreach ($hebergements as $hebergement) : ?>
      <article class="carte carte-zone bord-famille">
        <h3><?= $hebergement['titre'] ?></h3>
        <ul class="caracteristiques">
          <li><?= $hebergement['surface'] ?></li>
          <li><?= $hebergement['capacite'] ?></li>
        </ul>
        <p><?= $hebergement['detail'] ?></p>
        <p class="prix">À partir de <?= $hebergement['prix'] ?> € la nuit</p>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section">
  <p class="surtitre">Équipements</p>
  <h2>Dans chaque hébergement</h2>

  <ul class="liste-equipements">
    <?php foreach ($equipements as $equipement) : ?>
      <li><?= $equipement ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="section">
  <p class="surtitre">Pour les enfants</p>
  <h2>Tout est à côté</h2>

  <div class="grille grille-3">
    <?php foreach ($proximite as $lieu) : ?>
      <article class="carte">
        <h3><?= $lieu['titre'] ?></h3>
        <p><?= $lieu['texte'] ?></p>
      </article>
    <?php endforeach; ?>
  </div>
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
    <p>À l'est du camping, près de la piscine et des mobil-homes.</p>
    <a class="btn btn-secondary" href="/camping_td22/public/index.php?page=localisation">
      Voir le plan du camping
    </a>
  </div>
</section>
