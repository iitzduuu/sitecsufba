<nav id="nav" class="flex flex-row justify-between items-center w-full">
    <a href="index.php">
        <img src="img/IEEE-CS_LogoTM-orange.png"
             alt="Logo do capítulo estudantil IEEE Computer Society da Universidade Federal da Bahia"
             id="logo-ieeecs" class="logo" style="height:2rem;">
    </a>

    <button type="button" id="open-nav" class="btn square lg:hidden">///</button>

    <div id="nav-modal-overlay">
        <div class="nav-modal-content" style="gap: 3.5rem;">
            <ul class="routes w-full lg:w-fit mb-3 lg:mb-0" style="grid-template-columns: repeat(3, auto);">
                <li>
                    <a href="index.php" <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'style="border-color:var(--organge-cs);color:var(--organge-cs)"' : '' ?>>Início</a>
                </li>
                <li>
                    <a href="projetos.php" <?= basename($_SERVER['PHP_SELF']) === 'projetos.php' ? 'style="border-color:var(--organge-cs);color:var(--organge-cs)"' : '' ?>>Projetos</a>
                </li>
                <li>
                    <a href="estatuto.php" <?= basename($_SERVER['PHP_SELF']) === 'estatuto.php' ? 'style="border-color:var(--organge-cs);color:var(--organge-cs)"' : '' ?>>Estatuto</a>
                </li>
            </ul>


        </div>
    </div>
</nav>

<script src="js/nav.js" defer></script>
