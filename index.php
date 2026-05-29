<?php 
$titulo_pagina = "Contabilidade Digital e Consultiva";
$url_json = "https://api-falcon.sitecontabil.com.br/json/?db=sc_noticias&limite=3";
include 'header.php';

// Carregar arquivos adicionais de conteúdo
require_once("contents/counters.php");
require_once("contents/metodos.php");
require_once("contents/faq.php");
?>

<!-- MAIN HERO SECTION -->
<section class="hero-section position-relative">
    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>
    
    <div class="container position-relative z-3">
        <div class="row align-items-center gy-5">
            <!-- Hero Text -->
            <div class="col-lg-6 text-center text-lg-start" data-aos="fade-right">
                <span class="badge-premium">
                    <i class="fa-solid fa-star me-2"></i>Contabilidade Inteligente
                </span>
                <h1 class="display-3 fw-extrabold mb-4 lh-sm">
                    Descomplicamos a <br>
                    <span class="text-gradient">vida contábil</span> <br>
                    da sua empresa.
                </h1>
                <p class="hero-subtitle mb-4">
                    Conectamos tecnologia de ponta com suporte humano especializado para impulsionar a gestão fiscal, trabalhista e tributária do seu negócio.
                </p>
                <div class="hero-btn-group justify-content-center justify-content-lg-start">
                    <a href="<?= whatsapp('Olá! Gostaria de falar com um especialista sobre a minha empresa.') ?>" target="_blank" class="btn-premium-solid">
                        <i class="fa-solid fa-comment-dots"></i> Falar com Especialista
                    </a>
                    <a href="<?= base_url('sobre') ?>" class="btn-premium-outline">
                        Conheça o Escritório <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Hero Dashboard Graphics -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-mockup-container">
                    <!-- Main Dashboard Window -->
                    <div class="hero-dashboard-card glass-panel">
                        <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-light pb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-block bg-success rounded-circle" style="width: 10px; height: 10px;"></span>
                                <h6 class="m-0 fw-bold">Visão Geral Contábil</h6>
                            </div>
                            <span class="badge bg-light text-dark rounded-pill py-1 px-2 small fw-bold">Live</span>
                        </div>
                        
                        <!-- Mini Charts/Details -->
                        <div class="mb-4">
                            <span class="text-muted small d-block mb-1">Faturamento Acumulado</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h3 class="m-0 fw-extrabold">R$ 142.850,00</h3>
                                <span class="text-success small fw-bold"><i class="fa-solid fa-arrow-trend-up"></i> +12%</span>
                            </div>
                        </div>
                        
                        <!-- List Group -->
                        <div class="d-flex flex-column gap-3 mb-2">
                            <div class="d-flex align-items-center justify-content-between p-2 rounded bg-light bg-opacity-25 border border-light">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="fa-solid fa-receipt text-primary fs-5"></i>
                                    <div>
                                        <p class="m-0 small fw-bold">Planejamento Tributário</p>
                                        <span class="text-muted" style="font-size: 0.75rem;">Simulação Simples Nacional</span>
                                    </div>
                                </div>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 small">Ativo</span>
                            </div>
                            
                            <div class="d-flex align-items-center justify-content-between p-2 rounded bg-light bg-opacity-25 border border-light">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="fa-solid fa-users-gear text-primary fs-5"></i>
                                    <div>
                                        <p class="m-0 small fw-bold">Folha de Pagamento</p>
                                        <span class="text-muted" style="font-size: 0.75rem;">Folha de Sócios & Colaboradores</span>
                                    </div>
                                </div>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 small">Em dia</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Decorative Floating Card 1 -->
                    <div class="floating-element float-1 d-flex align-items-center gap-3">
                        <div class="icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block small" style="font-size: 0.75rem;">Economia Tributária</span>
                            <span class="fw-extrabold text-success fs-6">R$ 18.400 / ano</span>
                        </div>
                    </div>
                    
                    <!-- Decorative Floating Card 2 -->
                    <div class="floating-element float-2 d-flex align-items-center gap-3">
                        <div class="icon">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block small" style="font-size: 0.75rem;">Obrigações Fiscais</span>
                            <span class="fw-bold text-dark fs-6">100% Entregues</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- INDUSTRIES MARQUEE / TRUST BANNER -->
<section class="py-5 section-bg-accent border-top border-bottom border-light">
    <div class="container">
        <p class="text-center text-muted small fw-bold text-uppercase letter-spacing-1 mb-4">
            Especialistas em diversos nichos de mercado
        </p>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4 justify-content-center align-items-center text-center">
            <div class="col">
                <div class="d-flex align-items-center justify-content-center gap-2 text-muted">
                    <i class="fa-solid fa-laptop-code fs-4 text-primary"></i>
                    <span class="fw-semibold">Tecnologia & SaaS</span>
                </div>
            </div>
            <div class="col">
                <div class="d-flex align-items-center justify-content-center gap-2 text-muted">
                    <i class="fa-solid fa-cart-shopping fs-4 text-primary"></i>
                    <span class="fw-semibold">E-commerce</span>
                </div>
            </div>
            <div class="col">
                <div class="d-flex align-items-center justify-content-center gap-2 text-muted">
                    <i class="fa-solid fa-user-doctor fs-4 text-primary"></i>
                    <span class="fw-semibold">Saúde & Clínicas</span>
                </div>
            </div>
            <div class="col">
                <div class="d-flex align-items-center justify-content-center gap-2 text-muted">
                    <i class="fa-solid fa-handshake fs-4 text-primary"></i>
                    <span class="fw-semibold">Prestadores de Serviços</span>
                </div>
            </div>
            <div class="col">
                <div class="d-flex align-items-center justify-content-center gap-2 text-muted">
                    <i class="fa-solid fa-store fs-4 text-primary"></i>
                    <span class="fw-semibold">Comércio & Varejo</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SOLUTIONS GRID (SERVICES CARDS) -->
<section class="section-padding position-relative">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="section-tag">Nossas Soluções</span>
                <h2 class="section-title">Contabilidade sob medida para o seu negócio</h2>
                <p class="section-subtitle">
                    Oferecemos pacotes integrados e suporte consultivo completo para organizar sua contabilidade, reduzir impostos de forma legal e dar segurança à sua tomada de decisões.
                </p>
            </div>
        </div>
        
        <div class="row g-4 justify-content-center">
            <?php 
            $cores_cards = ['bg-primary-gradient', 'bg-secondary-gradient', 'bg-tertiary-gradient', 'bg-primary-gradient'];
            $icones_cards = ['fa-solid fa-chart-pie', 'fa-solid fa-file-invoice-dollar', 'fa-solid fa-people-group', 'fa-solid fa-rocket'];
            foreach($servicos as $key => $s): 
                $cor = isset($cores_cards[$key]) ? $cores_cards[$key] : 'bg-primary-gradient';
                $icone = isset($icones_cards[$key]) ? $icones_cards[$key] : 'fa-solid fa-briefcase';
            ?>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $key * 100; ?>">
                    <div class="card-premium">
                        <div class="card-icon-wrapper <?= $cor; ?>">
                            <i class="<?= $icone; ?>"></i>
                        </div>
                        <h3 class="card-premium-title"><?= $s['titulo']; ?></h3>
                        <p class="card-premium-text"><?= $s['intro']; ?>. Soluções completas com processos otimizados e suporte ágil.</p>
                        <a href="<?= base_url($s['link']); ?>" class="card-premium-link mt-auto">
                            Saiba mais <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- COUNTERS SECTION -->
<section class="py-5 section-bg-solid border-top border-bottom border-light">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <?php foreach($counters as $key => $c): ?>
                <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="<?= $key * 100; ?>">
                    <div class="stat-item">
                        <div class="stat-number"><?= $c['valor']; ?></div>
                        <div class="stat-label"><?= $c['titulo']; ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- BUSINESS NEWS SECTION -->
<section class="section-padding news-section position-relative">
    <div class="container">
        <div class="row justify-content-between align-items-end mb-5" data-aos="fade-up">
            <div class="col-lg-7 text-center text-lg-start">
                <span class="section-tag">Fique Atualizado</span>
                <h2 class="section-title mb-0">Últimas Notícias Empresariais</h2>
                <p class="section-subtitle mt-2 mb-0">
                    Acompanhe as principais informações sobre legislação tributária, contabilidade e gestão de negócios.
                </p>
            </div>
            <div class="col-lg-auto mt-4 mt-lg-0 text-center">
                <a href="https://sitecontabil.com.br/noticias_empresariais" target="_blank" class="btn-premium-outline">
                    Ver Todas as Notícias <i class="fa-solid fa-arrow-right-long ms-2"></i>
                </a>
            </div>
        </div>
        
        <?php if (!empty($json)): ?>
            <div class="row g-4 justify-content-center">
                <?php foreach($json as $key => $noticia): ?>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $key * 100; ?>">
                        <article class="news-card">
                            <div class="news-card-meta">
                                <span class="news-card-date">
                                    <i class="fa-regular fa-calendar-days"></i> 
                                    <?= mostra_data($noticia->pubdate, '%d/%m/%Y'); ?>
                                </span>
                                <?php if (!empty($noticia->fonte)): ?>
                                    <span class="news-card-source"><?= htmlspecialchars($noticia->fonte); ?></span>
                                <?php endif; ?>
                            </div>
                            <h3 class="news-card-title"><?= htmlspecialchars($noticia->titulo); ?></h3>
                            <p class="news-card-desc"><?= htmlspecialchars($noticia->descricao); ?></p>
                            <a href="<?= $noticia->link; ?>" target="_blank" class="news-card-link">
                                Ler notícia completa <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-newspaper fs-1 text-muted opacity-50 mb-3"></i>
                <p class="text-muted">Nenhuma notícia encontrada no momento.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- WORKFLOW ONBOARDING TIMELINE -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center gy-5 justify-content-between">
            <!-- Information Panel -->
            <div class="col-lg-5" data-aos="fade-right">
                <span class="section-tag">Como Funciona</span>
                <h2 class="section-title">Migração fácil e sem dores de cabeça</h2>
                <p class="section-subtitle mb-4">
                    Mudar de contador ou abrir a sua empresa não precisa ser um pesadelo burocrático. Nossa equipe de transição resolve tudo para você de forma rápida, segura e sem custo adicional.
                </p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-circle-check text-success fs-5"></i>
                        <span class="fw-semibold">Transição gratuita de contabilidade anterior</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-circle-check text-success fs-5"></i>
                        <span class="fw-semibold">Planejamento societário e tributário inicial gratuito</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-circle-check text-success fs-5"></i>
                        <span class="fw-semibold">Atendimento humanizado via WhatsApp e Telefone</span>
                    </div>
                </div>
                <div class="mt-4 pt-2">
                    <a href="<?= whatsapp('Olá! Gostaria de saber como funciona para migrar a minha empresa.') ?>" target="_blank" class="btn-premium-solid">
                        <i class="fa-solid fa-rotate"></i> Iniciar Migração Grátis
                    </a>
                </div>
            </div>
            
            <!-- Timeline -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="process-timeline">
                    <?php foreach($metodos as $key => $m): ?>
                        <div class="process-step">
                            <div class="process-icon">
                                <i class="<?= $m['icone']; ?>"></i>
                            </div>
                            <div class="process-content">
                                <h4><?= $m['titulo']; ?></h4>
                                <p><?= $m['descricao']; ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ SECTION ACCORDION -->
<section class="section-padding section-bg-accent border-top border-bottom border-light position-relative">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="section-tag">FAQ</span>
                <h2 class="section-title">Perguntas Frequentes</h2>
                <p class="section-subtitle">
                    Tem dúvidas sobre impostos, migração de regime contábil ou processos fiscais? Reunimos as respostas principais que sua empresa precisa saber.
                </p>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
                <div class="accordion accordion-premium" id="faqAccordion">
                    <?php foreach($faqs as $key => $faq): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading-<?= $key; ?>">
                                <button class="accordion-button <?= $key === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse-<?= $key; ?>" aria-expanded="<?= $key === 0 ? 'true' : 'false'; ?>" aria-controls="faqCollapse-<?= $key; ?>">
                                    <?= $faq['pergunta']; ?>
                                </button>
                            </h2>
                            <div id="faqCollapse-<?= $key; ?>" class="accordion-collapse collapse <?= $key === 0 ? 'show' : ''; ?>" aria-labelledby="faqHeading-<?= $key; ?>" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <?= $faq['resposta']; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION (CTA) SECTION -->
<section class="section-padding">
    <div class="container">
        <div class="glass-panel p-5 rounded-5 border border-light position-relative overflow-hidden text-center" data-aos="zoom-in">
            <div class="ambient-glow glow-1" style="opacity: 0.1; top: -50%; left: -20%;"></div>
            <div class="ambient-glow glow-2" style="opacity: 0.1; bottom: -50%; right: -20%;"></div>
            
            <div class="position-relative z-3 py-3">
                <span class="badge-premium mx-auto">
                    <i class="fa-solid fa-bolt me-2"></i>Atendimento Imediato
                </span>
                <h2 class="display-5 fw-extrabold mb-4 mt-2">
                    Pronto para acelerar os resultados <br>
                    da sua empresa?
                </h2>
                <p class="mx-auto text-muted mb-5 text-center" style="max-width: 600px;">
                    Fale com um consultor agora mesmo e tire todas as suas dúvidas sobre impostos, regime societário e segurança fiscal para a sua empresa.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= whatsapp('Olá! Gostaria de agendar uma consulta contábil com um especialista.') ?>" target="_blank" class="btn-premium-solid btn-lg">
                        <i class="fa-brands fa-whatsapp fs-5"></i> Falar no WhatsApp
                    </a>
                    <a href="<?= base_url('contato') ?>" class="btn-premium-outline btn-lg text-dark">
                        Ver Canais de Contato <i class="fa-solid fa-envelope ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>