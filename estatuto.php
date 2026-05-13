<?php
$pageTitle = 'Estatuto — IEEE CS UFBA';
include 'includes/header.php';
include 'includes/nav.php';
?>

<main style="padding-top: 80px; display: flex; flex-direction: column; gap: 2rem; padding-bottom: 3rem;">

    <div style="padding: 0 1.5rem;">
        <h1 style="font-size: 1.5rem; font-weight: 700; margin: 0 0 0.25rem 0;">Estatuto</h1>
    </div>

    <div style="padding: 0 1.5rem; max-width: 800px;">
        <p style="font-size: 0.875rem; line-height: 1.7; text-align: justify; margin-bottom: 2rem;">
            Esta página é dedicada ao estatuto do capítulo estudantil IEEE Computer Society UFBA. Aqui serão
            apresentados os regulamentos, as diretrizes de funcionamento, os direitos e deveres dos membros, e a
            estrutura organizacional do grupo.
        </p>

        <a href="pdf/statute.pdf" download style="display: inline-flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.25rem; border: 2px solid rgba(0,0,0,0.8); border-radius: 5px; font-weight: 600; font-size: 0.875rem; text-decoration: none; color: rgba(0,0,0,0.9); background: rgba(255,255,255,0.9);">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 1.25rem; height: 1.25rem; flex-shrink: 0;">
                <path d="M7 18H17V16H7V18M17 12L12 17L7 12L8.41 10.59L11 13.17V2H13V13.17L15.59 10.59L17 12M7 6H9.18C9.6 4.84 10.7 4 12 4C13.3 4 14.4 4.84 14.82 6H17C18.1 6 19 6.9 19 8V20C19 21.1 18.1 22 17 22H7C5.9 22 5 21.1 5 20V8C5 6.9 5.9 6 7 6Z"/>
            </svg>
            Baixe o estatuto atualizado
        </a>
    </div>

    <p style="font-size: 0.75rem; text-align: center; color: #6b7280; padding: 0 1.5rem;"><strong>Ou leia abaixo</strong></p>

    <div style="width: 100%; padding: 0 1.5rem;">
        <iframe src="pdf/statute.pdf" style="width: 100%; height: 700px; border: none; display: block; margin: 0 auto;" type="application/pdf"></iframe>
    </div>

</main>

<?php include 'includes/footer.php'; ?>
