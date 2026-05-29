<?php 
$titulo_pagina = "Departamento Trabalhista - Serviços";
include 'header.php';

// Acessar o serviço correspondente
$servico_atual = null;
foreach($servicos as $s) {
    if(basename($s['link'], '.php') == 'servicos-trabalhista') {
        $servico_atual = $s;
        break;
    }
}
if(!$servico_atual) {
    $servico_atual = [
        'titulo' => 'Departamento Trabalhista',
        'intro' => 'Legislação e segurança jurídica na gestão dos seus colaboradores.',
        'whatsapp_msg' => 'Olá, gostaria de saber mais sobre Departamento Trabalhista!'
    ];
}
?>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="ambient-glow glow-1"></div>
    <div class="container position-relative z-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('#servicos') ?>">Serviços</a></li>
                <li class="breadcrumb-item active" aria-current="page">Departamento Trabalhista</li>
            </ol>
        </nav>
        <h1 class="page-title text-center text-lg-start mt-3"><?= $servico_atual['titulo']; ?></h1>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center gy-5 justify-content-between">
            <!-- Details Column -->
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-tag">Departamento Pessoal</span>
                <h2 class="section-title">Evite passivos trabalhistas com processos rigorosos.</h2>
                <p class="lead mb-4">
                    <?= $servico_atual['intro']; ?>. Gerenciamos todos os aspectos da rotina trabalhista, desde a admissão de novos colaboradores até rescisões e folha de pagamento.
                </p>
                <p class="text-muted mb-4">
                    O gerenciamento de recursos humanos e obrigações trabalhistas requer rigoroso acompanhamento das atualizações legais (CLT) e das convenções coletivas de cada categoria. Nosso departamento pessoal realiza o processamento completo de folha de pagamento, cálculo de férias, 13º salário, guias de INSS/FGTS, e-Social e todas as declarações exigidas pelo Ministério do Trabalho.
                </p>
                
                <!-- Highlights List -->
                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-square-check text-primary fs-5 mt-1"></i>
                        <div>
                            <h5 class="fw-bold mb-1" style="font-size: 1rem;">Folha de Pagamento & e-Social</h5>
                            <span class="text-muted small">Cálculo e emissão de contracheques de pró-labore de sócios, folha de funcionários e envio ao e-Social.</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-square-check text-primary fs-5 mt-1"></i>
                        <div>
                            <h5 class="fw-bold mb-1" style="font-size: 1rem;">Processos de Admissão & Rescisão</h5>
                            <span class="text-muted small">Suporte na elaboração de contratos de trabalho e homologações de rescisões conforme a lei.</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Graphic Illustration Card -->
            <div class="col-lg-5" data-aos="fade-left">
                <div class="glass-panel p-4 p-md-5 rounded-5 border border-light text-center position-relative">
                    <div class="ambient-glow glow-2" style="opacity: 0.1; top: -10%; right: -10%;"></div>
                    <i class="fa-solid fa-users-gear text-gradient display-4 mb-4"></i>
                    <h4 class="fw-bold mb-3">Gestão de Equipe Eficaz</h4>
                    <p class="text-muted small mb-4">
                        Proteja a sua empresa de riscos fiscais e trabalhistas, confiando o departamento de pessoal a assessores experientes e dedicados ao seu negócio.
                    </p>
                    <a href="<?= whatsapp(urlencode($servico_atual['whatsapp_msg'])) ?>" target="_blank" class="btn-premium-solid w-100 justify-content-center py-3">
                        <i class="fa-brands fa-whatsapp"></i> Consultar Especialista
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
