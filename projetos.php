<?php
$pageTitle = 'Projetos — IEEE CS UFBA';

$groups = [
    ['name' => 'Inteligência Artificial',  'description' => 'Grupo focado em estudar e desenvolver soluções de IA.'],
    ['name' => 'Cyber Segurança',          'description' => 'Frente de estudos e projetos em segurança da informação.'],
    ['name' => 'Desenvolvimento Web',      'description' => 'Equipe dedicada à criação de aplicações web modernas, explorando front-end e back-end.'],
    ['name' => 'Dados',      'description' => 'Equipe dedicada ao desenvolvimento em projetos na área de dados, explorando a visualização, machine learning e soluções orientadas por dados.'],
];

include 'includes/header.php';
include 'includes/nav.php';
?>

<main style="padding-top: 80px; display: flex; flex-direction: column; gap: 2rem; padding-bottom: 3rem;">

    <div style="padding: 0 1.5rem;">
        <h1 style="font-size: 1.5rem; font-weight: 700; margin: 0 0 0.25rem 0;">Nossos Projetos</h1>
        <span style="font-size: 0.75rem; color: #6b7280;">Projetos mais recentes</span>
    </div>

    <div style="padding: 0 1.5rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem;">Grupos de Projeto</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <?php foreach ($groups as $group): ?>
            <div style="border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1.5rem; box-shadow: 0 1px 8px rgba(0,0,0,0.1); background: #fff;">
                <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.75rem;"><?= htmlspecialchars($group['name']) ?></h3>
                <p style="color: #374151; font-size: 0.875rem; line-height: 1.6;"><?= htmlspecialchars($group['description']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</main>

<?php include 'includes/footer.php'; ?>
