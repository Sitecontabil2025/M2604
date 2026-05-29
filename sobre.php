<?php 
$titulo_pagina = "Institucional - Sobre Nós";
include 'header.php';

// Carregar conteúdo institucional
require_once("contents/institucional.php");
?>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="ambient-glow glow-1"></div>
    <div class="container position-relative z-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Institucional</li>
            </ol>
        </nav>
        <h1 class="page-title text-center text-lg-start mt-3">Sobre Nós</h1>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center gy-5 justify-content-between">
            <!-- Details Text -->
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-tag">Nossa Trajetória</span>
                <h2 class="section-title">Tecnologia, proximidade e inteligência contábil.</h2>
                <p class="lead mb-4">
                    Nascemos com o propósito de redefinir o relacionamento entre empresas e contabilidade. Acreditamos que a gestão contábil deve ser uma ferramenta de crescimento, não um obstáculo burocrático.
                </p>
                <p class="text-muted mb-4">
                    Com mais de 25 anos de mercado, nosso escritório evoluiu para o modelo digital consultivo, conectando as melhores ferramentas de automação com uma equipe técnica multidisciplinar. Nosso foco é dar tranquilidade para que você foque exclusivamente em expandir seu negócio, enquanto cuidamos de toda a segurança jurídica, fiscal e trabalhista da sua empresa.
                </p>
                <div class="row g-4 mt-2">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-users text-primary fs-3"></i>
                            <div>
                                <h4 class="m-0 fw-bold">Humanizado</h4>
                                <span class="text-muted small">Suporte direto e próximo</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-nodes text-primary fs-3"></i>
                            <div>
                                <h4 class="m-0 fw-bold">Inovador</h4>
                                <span class="text-muted small">Processos ágeis & digitais</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Graphic Illustration Card -->
            <div class="col-lg-5" data-aos="fade-left">
                <div class="glass-panel p-4 rounded-5 border border-light position-relative">
                    <div class="ambient-glow glow-2" style="opacity: 0.1; top:-20%; right:-20%;"></div>
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-award text-warning me-2"></i> Por que nos escolher?</h5>
                    <p class="small text-muted mb-4">
                        Garantimos que todas as suas obrigações acessórias federais, estaduais e municipais sejam analisadas e validadas por especialistas antes do envio, evitando surpresas com o Fisco.
                    </p>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3 p-3 rounded bg-light bg-opacity-25 border border-light">
                            <i class="fa-solid fa-calculator text-primary fs-4 mt-1"></i>
                            <div>
                                <h6 class="m-0 fw-bold">Redução de Custos Fiscais</h6>
                                <p class="m-0 small text-muted">Estudo tributário contínuo para manter sua empresa sempre no regime mais econômico.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 p-3 rounded bg-light bg-opacity-25 border border-light">
                            <i class="fa-solid fa-circle-check text-primary fs-4 mt-1"></i>
                            <div>
                                <h6 class="m-0 fw-bold">Transparência Absoluta</h6>
                                <p class="m-0 small text-muted">Todas as certidões, impostos e guias disponibilizados de forma clara e organizada.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MISSÃO, VISÃO E VALORES (DYNAMIC LOOP) -->
<section class="section-padding section-bg-solid border-top border-bottom border-light">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="section-tag">Fundamentos</span>
                <h2 class="section-title">O que norteia nosso trabalho diário</h2>
                <p class="section-subtitle">
                    Nossos pilares fundamentais refletem o compromisso contínuo com a ética contábil, a segurança fiscal e o sucesso de nossos parceiros de negócios.
                </p>
            </div>
        </div>
        
        <div class="row g-4 justify-content-center">
            <?php 
            $cores_mvv = ['bg-primary-gradient', 'bg-secondary-gradient', 'bg-tertiary-gradient'];
            foreach($mvv as $key => $item): 
                $cor = isset($cores_mvv[$key]) ? $cores_mvv[$key] : 'bg-primary-gradient';
            ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $key * 100; ?>">
                    <div class="card-premium">
                        <div class="card-icon-wrapper <?= $cor; ?>">
                            <i class="<?= $item['icon']; ?>"></i>
                        </div>
                        <h3 class="card-premium-title"><?= $item['titulo']; ?></h3>
                        <p class="card-premium-text mb-0"><?= $item['texto']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CALL TO ACTION (CTA) -->
<section class="section-padding text-center">
    <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in">
            <div class="col-lg-8">
                <h2 class="fw-extrabold display-6 mb-4">Traga sua empresa para o futuro da contabilidade.</h2>
                <p class="text-muted mb-5">Nossa equipe está pronta para receber seu negócio e otimizar todos os seus fluxos contábeis, garantindo conformidade total e economia fiscal.</p>
                <a href="<?= whatsapp('Olá! Quero agendar uma reunião contábil para conhecer as soluções do escritório.') ?>" target="_blank" class="btn-premium-solid btn-lg">
                    <i class="fa-solid fa-calendar-check"></i> Falar com Especialista
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
