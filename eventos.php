<?php
$pageTitle = 'Eventos — IEEE CS UFBA';

$events = []; // Adicione eventos aqui quando houver

include 'includes/header.php';
include 'includes/nav.php';
?>

<main>

    <!-- HEADER DA PÁGINA -->
    <div class="page-header">
        <h1>Nossos eventos</h1>
        <span>Eventos mais recentes</span>
    </div>

    <article class="content-list">
        <?php if (empty($events)): ?>
            <span class="empty-state">Nada a ser visto aqui. Volte em outro momento!</span>
        <?php else: ?>
            <div class="card-list">
                <?php foreach ($events as $event): ?>
                <div class="event-card">
                    <?php if (!empty($event['img'])): ?>
                    <div class="card-img">
                        <img src="<?= htmlspecialchars($event['img']) ?>" alt="<?= htmlspecialchars($event['name']) ?>"/>
                    </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h2><?= htmlspecialchars($event['name']) ?></h2>
                        <span class="card-meta"><?= htmlspecialchars($event['date']) ?></span>
                        <p><?= htmlspecialchars($event['description']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </article>

</main>

<?php include 'includes/footer.php'; ?>
