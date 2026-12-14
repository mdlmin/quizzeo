<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php" aria-label="Quizzeo accueil">
            <span class="brand-ipssi">.IPSSI</span>
            <span class="brand-divider"></span>
            <span class="brand-name">QUIZZEO</span>
        </a>
        <nav class="main-nav" aria-label="Navigation principale">
            <a class="<?= basename($_SERVER['SCRIPT_NAME']) === 'index.php' ? 'active' : '' ?>" href="index.php">Catalogue</a>
            <a class="nav-create <?= basename($_SERVER['SCRIPT_NAME']) === 'create.php' ? 'active' : '' ?>" href="create.php"><span aria-hidden="true">+</span> Créer un quiz</a>
        </nav>
    </div>
</header>
