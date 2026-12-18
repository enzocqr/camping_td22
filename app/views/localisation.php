<section>
  <p class="surtitre">Localisation</p>
  <h1>Plan du camping</h1>
  <p class="chapo">Repérez les hébergements, les services et les loisirs avant d'arriver.</p>

  <div class="bloc-plan">
    <div class="plan">
      <img src="/camping_td22/public/img/preview.png" alt="Plan du camping vu du ciel">
      <?php foreach ($points as $i => $point) : ?>
        <div class="point type-<?= $point['type'] ?>" style="left: <?= $point['x'] ?>%; top: <?= $point['y'] ?>%">
          <?= $i + 1 ?>
          <span class="label"><?= $point['nom'] ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="legende">
      <h2>Légende</h2>
      <ol>
        <?php foreach ($points as $i => $point) : ?>
          <li>
            <span class="num type-<?= $point['type'] ?>"><?= $i + 1 ?></span>
            <?= $point['nom'] ?>
          </li>
        <?php endforeach; ?>
      </ol>
      <p class="types">
        <span><span class="pastille type-service"></span>Services</span>
        <span><span class="pastille type-hebergement"></span>Hébergements</span>
        <span><span class="pastille type-loisir"></span>Loisirs</span>
      </p>
    </div>
  </div>
</section>