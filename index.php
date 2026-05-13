<?php
$pageTitle = 'IEEE Computer Society UFBA';

$memberCount    = 9;
$volunteerCount = 45;
$awardCount     = 1;
$projectCount   = 10;

$selective = [];

$directors = [
    ['name' => 'Ariel Santos',      'role' => 'Chair',       'img' => 'img/diretoria/ariel.jpg'],
    ['name' => 'Sofia Sacramento',  'role' => 'Vice-chair',  'img' => 'img/diretoria/sophia.png'],
    ['name' => 'Anderson Carvalho', 'role' => 'Secretário',  'img' => 'img/diretoria/anderson.jpg'],
    ['name' => 'Akhenaton Gomes',   'role' => 'Tesoureiro',  'img' => 'img/diretoria/akhenaton.jpeg'],
    ['name' => 'Eduardo Coutinho',  'role' => 'Webmaster',   'img' => 'img/diretoria/eduardo.jpg'],
];

include 'includes/header.php';
include 'includes/nav.php';
?>

<style>
    /* BANNER */
    .banner {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 2rem 1.5rem;
        margin-top: 80px;
    }
    @media (min-width: 1024px) {
        .banner { grid-template-columns: 1fr 1fr; }
        .banner-text { align-items: flex-end; text-align: right; }
        .banner-text h1 { text-align: right; }
        .banner-text .slogan { text-align: right; }
        .banner-text .stats-list { justify-items: end; }
        .stats-item { align-items: flex-end !important; }
    }
    .banner-text {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1.5rem;
        justify-content: space-between;
    }
    .banner-text h1 {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        line-height: 1.2;
        margin: 0;
        text-align: center;
    }
    .slogan {
        font-size: 1rem;
        font-weight: 300;
        line-height: 1.7;
        color: rgba(0,0,0,0.9);
        text-align: center;
        width: 80%;
    }
    @media (min-width: 1024px) { .slogan { width: 60%; } }
    .stats-list {
        display: grid;
        grid-template-columns: repeat(4, auto);
        gap: 2rem;
        width: 100%;
    }
    @media (max-width: 640px) { .stats-list { grid-template-columns: repeat(2, 1fr); } }
    .stats-item {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .stats-item strong {
        font-size: 2.5rem;
        font-style: italic;
        font-weight: 700;
        display: block;
        line-height: 1;
    }
    .stats-item span {
        font-size: 0.75rem;
        text-align: center;
        display: block;
    }
    .banner-img {
        border-radius: 5px;
        overflow: hidden;
        box-shadow: 0 1px 8px rgba(0,0,0,0.25);
    }
    .banner-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    @media (max-width: 1023px) { .banner-img { display: none; } }

    /* SECTIONS */
    .section-orange {
        padding: 2rem 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: rgba(250,164,26,0.7);
    }
    .section-white {
        padding: 2rem 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .section-dark {
        padding: 3rem 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: #111;
    }
    .section-title {
        font-size: clamp(1.25rem, 3vw, 1.875rem);
        font-weight: 700;
        margin-bottom: 1.25rem;
        text-align: center;
    }

    /* HISTORY */
    .history-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
        max-width: 900px;
        width: 100%;
    }
    @media (min-width: 1024px) { .history-grid { grid-template-columns: 1fr 1fr; align-items: center; } }
    .history-img {
        border-radius: 5px;
        overflow: hidden;
        max-height: 28rem;
        box-shadow: 0 1px 8px rgba(0,0,0,0.25);
    }
    .history-img img { width: 100%; height: 100%; object-fit: cover; display: block; }

    /* DIRECTORS */
    .directors-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1.5rem 2.5rem;
        width: 100%;
        max-width: 1000px;
    }
    .director-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 45%;
        max-width: 200px;
        padding: 1rem;
        border-radius: 5px;
        box-shadow: 0 1px 8px rgba(0,0,0,0.25);
        border: 2px solid transparent;
        transition: border-color 300ms;
        cursor: default;
    }
    @media (min-width: 768px) { .director-card { width: 22%; } }
    .director-card:hover { border-color: rgba(0,0,0,0.8); }
    .director-avatar {
        width: 85%;
        aspect-ratio: 1/1;
        border-radius: 50%;
        overflow: hidden;
        margin-bottom: 0.75rem;
        border: 2px solid transparent;
        transition: border-color 300ms;
    }
    .director-card:hover .director-avatar { border-color: rgba(0,0,0,0.8); }
    .director-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        box-shadow: none;
        transition: transform 300ms;
    }
    .director-card:hover .director-avatar img { transform: scale(1.25); }
    .director-name {
        font-size: 0.875rem;
        font-weight: 700;
        text-align: center;
        line-height: 1.3;
        display: block;
    }
    .director-role {
        font-size: 0.75rem;
        text-align: center;
        color: rgba(0,0,0,0.7);
        display: block;
    }

    /* SOCIAL BUTTONS */
    .social-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        background: rgba(250,164,26,1);
        border-radius: 5px;
        padding: 0.6rem;
        border: 2px solid transparent;
        transition: 300ms;
        text-decoration: none;
    }
    .social-btn svg { fill: #fff; width: 100%; height: 100%; }
    .social-btn:hover { background: transparent; border-color: rgba(250,164,26,1); }
    .social-btn:hover svg { fill: rgba(250,164,26,1); }
</style>

<main>

    <!-- BANNER -->
    <header class="banner">
        <div class="banner-text">
            <h1>IEEE Computer Society UFBA</h1>
            <p class="slogan">Empowering Computer Science and Engineering Professionals to Fuel Continued Advancement</p>
            <ul class="stats-list">
                <li class="stats-item">
                    <strong>+<?= $memberCount ?></strong>
                    <span>membros ativos</span>
                </li>
                <li class="stats-item">
                    <strong>+<?= $volunteerCount ?></strong>
                    <span>novos voluntários</span>
                </li>
                <li class="stats-item">
                    <strong>+<?= $awardCount ?></strong>
                    <span>prêmios conquistados</span>
                </li>
                <li class="stats-item">
                    <strong>+<?= $projectCount ?></strong>
                    <span>projetos concluídos</span>
                </li>
            </ul>
        </div>
        <div class="banner-img">
            <img src="img/equipe-cs.jpg" alt="Equipe IEEE CS UFBA"/>
        </div>
    </header>

    <!-- QUEM SOMOS -->
    <section class="section-orange">
        <h2 class="section-title">Quem somos?</h2>
        <div style="max-width: 65%; text-align: center;">
            <p style="font-size: 0.875rem; line-height: 1.7; margin-bottom: 1.5rem; text-align: center;">
                O <strong>IEEE Computer Society Student Chapter UFBA (CS UFBA)</strong> é a sociedade
                técnica de computação do <strong>Ramo Estudantil IEEE UFBA</strong>. Formado por
                estudantes de diferentes cursos, representamos a <strong>IEEE Computer Society na UFBA</strong>,
                promovendo atividades, eventos e projetos voltados ao desenvolvimento técnico e pessoal de seus
                membros e ao impacto positivo na sociedade.
            </p>
            <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem; text-align: center;">Confira nossos trabalhos recentes!</h3>
            <a href="projetos.php" style="display: inline-block; padding: 0.5rem 1.5rem; border: 2px solid rgba(0,0,0,0.9); border-radius: 12px; font-weight: 600; background: rgba(255,255,255,0.9); color: rgba(0,0,0,0.9); text-decoration: none;">
                Nossos Projetos
            </a>
        </div>
    </section>

    <!-- NOSSA HISTÓRIA -->
    <section class="section-white">
        <h2 class="section-title">Nossa história</h2>
        <div class="history-grid">
            <div class="history-img">
                <img src="img/sbrm-2024.JPG" alt="SBRM 2024"/>
            </div>
            <div>
                <p style="font-size: 0.875rem; line-height: 1.7; text-align: justify; margin-bottom: 1.5rem;">
                    A CS UFBA é o capítulo mais antigo do Ramo Estudantil IEEE UFBA e, assim como o próprio ramo, passou
                    por momentos de desativação. Durante os anos correntes de sua existência, desenvolveu atividades e
                    capacitações voltadas aos membros e não membros do ramo, com foco na computação e áreas correlatas.
                    Entre suas atividades recentes, destacam-se os desafios, grupos de estudos em programação, palestras
                    e workshops, além de representações em eventos do IEEE a nível regional, nacional e internacional.
                </p>
                <p style="font-size: 0.875rem; line-height: 1.7; text-align: justify;">
                    Em 2024, fomos premiados como Caso de Sucesso na SBRM, realizada na Colômbia, pelo Workshop de
                    Lógica de Programação Desplugada.
                </p>
            </div>
        </div>
    </section>

    <!-- VENHA PARA A CS -->
    <section class="section-dark" style="background-color: #111 !important;"">
        <h2 class="section-title" style="color: #fff;">
            Venha para a <span style="color: rgba(250,164,26,1);">CS</span>!
        </h2>
        <p style="font-size: 0.875rem; line-height: 1.7; text-align: center; color: rgba(255,255,255,0.9); max-width: 500px; margin-bottom: 1.5rem;">
            Se você é estudante de graduação da Universidade Federal da Bahia e também é apaixonado por computação,
            tecnologia e inovação, junte-se a nós!
        </p>
        <?php if (isset($selective['noticeUrl'], $selective['formUrl'])): ?>
            <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; justify-content: center;">
                <a href="<?= htmlspecialchars($selective['noticeUrl']) ?>" style="padding: 0.5rem 1.5rem; border: 2px solid #fff; border-radius: 5px; color: #fff; font-weight: 600; text-decoration: none;">Edital</a>
                <a href="<?= htmlspecialchars($selective['formUrl']) ?>" style="padding: 0.5rem 1.5rem; border-radius: 5px; background: rgba(250,164,26,1); color: #fff; font-weight: 600; text-decoration: none; border: 2px solid rgba(250,164,26,1);">Formulário</a>
            </div>
        <?php else: ?>
            <p style="font-size: 0.875rem; font-weight: 700; color: rgba(255,255,255,0.9); text-align: center; margin-bottom: 1rem;">
                Acompanhe nossas redes e não perca a próxima oportunidade de fazer parte do nosso time.
            </p>
            <div style="display: flex; gap: 0.75rem; justify-content: center;">
                <a href="https://www.instagram.com/ieeecsufba/" target="_blank" class="social-btn" title="Instagram">
                    <svg viewBox="0 0 256 256" xmlns="http://www.w3.org/2000/svg"><path d="M160,128a32,32,0,1,1-32-32A32.03667,32.03667,0,0,1,160,128Zm68-44v88a56.06353,56.06353,0,0,1-56,56H84a56.06353,56.06353,0,0,1-56-56V84A56.06353,56.06353,0,0,1,84,28h88A56.06353,56.06353,0,0,1,228,84Zm-52,44a48,48,0,1,0-48,48A48.05436,48.05436,0,0,0,176,128Zm16-52a12,12,0,1,0-12,12A12,12,0,0,0,192,76Z"/></svg>
                </a>
                <a href="https://www.youtube.com/@IEEEComputerSociety" target="_blank" class="social-btn" title="YouTube">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
                </a>
                <a href="https://www.linkedin.com/company/ieeecsufba/" target="_blank" class="social-btn" title="LinkedIn">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
            </div>
        <?php endif; ?>
    </section>

    <!-- DIRETORIA -->
    <section class="section-white">
        <h2 class="section-title">Conheça a nossa diretoria!</h2>
        <div class="directors-grid">
            <?php foreach ($directors as $director): ?>
            <div class="director-card">
                <div class="director-avatar">
                    <img src="<?= htmlspecialchars($director['img']) ?>" alt="Foto de <?= htmlspecialchars($director['name']) ?>"/>
                </div>
                <span class="director-name"><?= htmlspecialchars($director['name']) ?></span>
                <span class="director-role"><?= htmlspecialchars($director['role']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

</main>

<script src="js/stats-counter.js"></script>
<?php include 'includes/footer.php'; ?>