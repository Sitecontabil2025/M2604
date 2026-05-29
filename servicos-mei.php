<?php 
$titulo_pagina = "Contabilidade para MEI - Serviços";
include 'header.php';

// Acessar o serviço correspondente
$servico_atual = null;
foreach($servicos as $s) {
    if(basename($s['link'], '.php') == 'servicos-mei') {
        $servico_atual = $s;
        break;
    }
}
if(!$servico_atual) {
    $servico_atual = [
        'titulo' => 'Contabilidade para MEI',
        'intro' => 'Suporte e orientação fiscal para o microempreendedor individual.',
        'whatsapp_msg' => 'Olá, gostaria de saber mais sobre Contabilidade para MEI!'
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
                <li class="breadcrumb-item active" aria-current="page">Contabilidade para MEI</li>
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
                <span class="section-tag">Microempreendedor</span>
                <h2 class="section-title">Cresça com segurança e planejamento societário.</h2>
                <p class="lead mb-4">
                    <?= $servico_atual['intro']; ?>. Apoiamos o microempreendedor individual a manter suas obrigações mensais em dia e se planejar para o crescimento do faturamento.
                </p>
                <p class="text-muted mb-4">
                    O Microempreendedor Individual (MEI) possui obrigações fiscais específicas, como o controle mensal de faturamento, a emissão de notas fiscais e a Declaração Anual do Simples Nacional (DASN-SIMEI). Nossa assessoria ajuda o MEI a manter tudo regularizado, emitir relatórios de comprovação de renda corretos e orienta sobre o momento exato de realizar a migração segura para Microempresa (ME), evitando multas tributárias por estouro de faturamento.
                </p>
                
                <!-- Highlights List -->
                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-square-check text-primary fs-5 mt-1"></i>
                        <div>
                            <h5 class="fw-bold mb-1" style="font-size: 1rem;">DAS & Declaração Anual</h5>
                            <span class="text-muted small">Suporte na emissão mensal do DAS e preenchimento da Declaração de Faturamento Anual do MEI (DASN).</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-square-check text-primary fs-5 mt-1"></i>
                        <div>
                            <h5 class="fw-bold mb-1" style="font-size: 1rem;">Migração para Microempresa (ME)</h5>
                            <span class="text-muted small">Assessoria de ponta a ponta para enquadrar legalmente sua empresa em ME no Simples Nacional quando passar do teto do MEI.</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Graphic Illustration Card -->
            <div class="col-lg-5" data-aos="fade-left">
                <div class="glass-panel p-4 p-md-5 rounded-5 border border-light text-center position-relative">
                    <div class="ambient-glow glow-2" style="opacity: 0.1; top: -10%; right: -10%;"></div>
                    <i class="fa-solid fa-rocket text-gradient display-4 mb-4"></i>
                    <h4 class="fw-bold mb-3">Evite Complicações Fiscais</h4>
                    <p class="text-muted small mb-4">
                        Garanta a conformidade do seu MEI e prepare-se com inteligência e suporte contábil estratégico para as novas etapas de faturamento da sua empresa.
                    </p>
                    <a href="<?= whatsapp(urlencode($servico_atual['whatsapp_msg'])) ?>" target="_blank" class="btn-premium-solid w-100 justify-content-center py-3">
                        <i class="fa-brands fa-whatsapp"></i> Regularizar MEI Grátis
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
