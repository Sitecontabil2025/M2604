<?php 
$titulo_pagina = "Assessoria Empresarial - Serviços";
include 'header.php';

// Acessar o serviço correspondente
$servico_atual = null;
foreach($servicos as $s) {
    if(basename($s['link'], '.php') == 'servicos-assessoria-empresarial') {
        $servico_atual = $s;
        break;
    }
}
if(!$servico_atual) {
    $servico_atual = [
        'titulo' => 'Assessoria Empresarial',
        'intro' => 'Consultoria estratégica para impulsionar sua gestão corporativa.',
        'whatsapp_msg' => 'Olá, gostaria de saber mais sobre Assessoria Empresarial!'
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
                <li class="breadcrumb-item active" aria-current="page">Assessoria Empresarial</li>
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
                <span class="section-tag">Consultoria Estratégica</span>
                <h2 class="section-title">Decisões inteligentes para o futuro da sua empresa.</h2>
                <p class="lead mb-4">
                    <?= $servico_atual['intro']; ?>. Apoiamos empresários na tomada de decisões estratégicas de planejamento corporativo, societário e tributário.
                </p>
                <p class="text-muted mb-4">
                    Nossa assessoria empresarial foi desenvolvida para ajudar sua empresa a identificar gargalos de faturamento, oportunidades de redução legal de impostos (elisão fiscal) e conformidade societária total. Oferecemos diagnósticos profundos para empresas em fase de estruturação ou expansão de atividades.
                </p>
                
                <!-- Highlights List -->
                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-square-check text-primary fs-5 mt-1"></i>
                        <div>
                            <h5 class="fw-bold mb-1" style="font-size: 1rem;">Estudo Societário Completo</h5>
                            <span class="text-muted small">Análise de enquadramento de sócios, participações e capital social ideal.</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-square-check text-primary fs-5 mt-1"></i>
                        <div>
                            <h5 class="fw-bold mb-1" style="font-size: 1rem;">Diagnóstico e Elisão Fiscal</h5>
                            <span class="text-muted small">Planejamento focado em enquadrar legalmente sua empresa no regime que pague o menor imposto.</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Graphic Illustration Card -->
            <div class="col-lg-5" data-aos="fade-left">
                <div class="glass-panel p-4 p-md-5 rounded-5 border border-light text-center position-relative">
                    <div class="ambient-glow glow-2" style="opacity: 0.1; top: -10%; right: -10%;"></div>
                    <i class="fa-solid fa-chart-line text-gradient display-4 mb-4"></i>
                    <h4 class="fw-bold mb-3">Impulsione seus Resultados</h4>
                    <p class="text-muted small mb-4">
                        Conecte-se com assessores experientes e garanta que sua empresa cresça de forma sustentável e em total conformidade fiscal e jurídica.
                    </p>
                    <a href="<?= whatsapp(urlencode($servico_atual['whatsapp_msg'])) ?>" target="_blank" class="btn-premium-solid w-100 justify-content-center py-3">
                        <i class="fa-brands fa-whatsapp"></i> Falar com um Assessor
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
