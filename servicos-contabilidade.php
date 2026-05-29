<?php 
$titulo_pagina = "Contabilidade Completa - Serviços";
include 'header.php';

// Acessar o serviço correspondente
$servico_atual = null;
foreach($servicos as $s) {
    if(basename($s['link'], '.php') == 'servicos-contabilidade') {
        $servico_atual = $s;
        break;
    }
}
if(!$servico_atual) {
    $servico_atual = [
        'titulo' => 'Contabilidade Completa',
        'intro' => 'Precisão e responsabilidade na gestão contábil do seu negócio.',
        'whatsapp_msg' => 'Olá, gostaria de saber mais sobre Contabilidade Completa!'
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
                <li class="breadcrumb-item active" aria-current="page">Contabilidade Completa</li>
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
                <span class="section-tag">Gestão Fiscal & Contábil</span>
                <h2 class="section-title">Organização, conformidade e inteligência contábil.</h2>
                <p class="lead mb-4">
                    <?= $servico_atual['intro']; ?>. Cuidamos de toda a escrituração contábil, conciliações, balancetes e apuração de tributos com excelência profissional.
                </p>
                <p class="text-muted mb-4">
                    Manter as finanças e obrigações da sua empresa em dia é fundamental para garantir a estabilidade e evitar sanções tributárias. Nosso serviço de contabilidade completa cobre desde a escrituração digital de livros fiscais (SPED), controle de ativos, elaboração do Balanço Patrimonial (BP) e Demonstração do Resultado do Exercício (DRE) até o envio de todas as obrigações acessórias obrigatórias.
                </p>
                
                <!-- Highlights List -->
                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-square-check text-primary fs-5 mt-1"></i>
                        <div>
                            <h5 class="fw-bold mb-1" style="font-size: 1rem;">Escrituração Fiscal & Digital</h5>
                            <span class="text-muted small">Cálculo de guias de impostos federais, estaduais e municipais com relatórios analíticos de faturamento.</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-square-check text-primary fs-5 mt-1"></i>
                        <div>
                            <h5 class="fw-bold mb-1" style="font-size: 1rem;">Balanços & DRE</h5>
                            <span class="text-muted small">Elaboração anual de Balanço e DRE detalhados para comprovação financeira bancária e análise gerencial de lucros.</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Graphic Illustration Card -->
            <div class="col-lg-5" data-aos="fade-left">
                <div class="glass-panel p-4 p-md-5 rounded-5 border border-light text-center position-relative">
                    <div class="ambient-glow glow-2" style="opacity: 0.1; top: -10%; right: -10%;"></div>
                    <i class="fa-solid fa-file-signature text-gradient display-4 mb-4"></i>
                    <h4 class="fw-bold mb-3">Segurança e Tranquilidade</h4>
                    <p class="text-muted small mb-4">
                        Traga seus livros contábeis para o nosso escritório e garanta que todas as obrigações da sua empresa sejam resolvidas com máxima precisão por especialistas.
                    </p>
                    <a href="<?= whatsapp(urlencode($servico_atual['whatsapp_msg'])) ?>" target="_blank" class="btn-premium-solid w-100 justify-content-center py-3">
                        <i class="fa-brands fa-whatsapp"></i> Falar com um Contador
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
