<?php
// Page en cours, pour souligner le bon lien du menu
$pageActive = $_GET['page'] ?? 'accueil';
?>
<nav class="navbar" aria-label="Navigation principale">
  <div class="navbar-inner">
    <a class="logo" href="/camping_td22/public/index.php?page=accueil">
        <svg viewBox="0 0 32 32" aria-hidden="true">
            <path d="M16 28C6 20 3 14 3 10a6.5 6.5 0 0 1 13-2 6.5 6.5 0 0 1 13 2c0 4-3 10-13 18Z" fill="#3f6b2f"/>
            <path d="M16 26V12" stroke="#dde8b5" stroke-width="2" stroke-linecap="round"/>
        </svg>
        Sous les tilleuls
    </a>

    <button class="burger" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu">
      <span></span><span></span><span></span>
    </button>

    <ul class="menu" id="menu">
<<<<<<< HEAD
      <li><a href="/camping_td22/public/index.php?page=accueil">Accueil</a></li>
      <li class="sous-menu">
        <a href="/camping_td22/public/index.php?page=hebergement">Hébergements</a>
        <ul>
          <li><a href="/camping_td22/public/index.php?page=zone-famille">Zone famille</a></li>
          <li><a href="/camping_td22/public/index.php?page=zone-campeurs">Zone campeurs</a></li>
        </ul>
      </li>
      <li><a href="#">Activités</a></li>
      <li><a href="#">Tarifs</a></li>
      <li><a href="#">Contact</a></li>
      <li><a class="cta" href="#">Réserver</a></li>
=======
      <li><a class="<?php if ($pageActive === 'accueil') echo 'active'; ?>" href="/camping_td22/public/index.php?page=accueil">Accueil</a></li>
      <li><a class="<?php if ($pageActive === 'hebergements') echo 'active'; ?>" href="/camping_td22/public/index.php?page=hebergements">Hébergements</a></li>
      <li><a class="<?php if ($pageActive === 'activites') echo 'active'; ?>" href="/camping_td22/public/index.php?page=activites">Activités</a></li>
      <li><a class="<?php if ($pageActive === 'tarifs') echo 'active'; ?>" href="/camping_td22/public/index.php?page=tarifs">Tarifs</a></li>
      <li><a class="<?php if ($pageActive === 'contact') echo 'active'; ?>" href="/camping_td22/public/index.php?page=contact">Contact</a></li>
      <li><a class="cta" href="/camping_td22/public/index.php?page=reserver">Réserver</a></li>
>>>>>>> c0224441de2db8c9188e9b562489baf9aba66585
      <li class="lang"><a class="active" href="?lang=fr">FR</a> | <a href="?lang=en">EN</a></li>
    </ul>

  </div>
</nav>