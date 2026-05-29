<?php 
$titulo_pagina = "Fale Conosco - Contato";
include 'header.php';
?>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="ambient-glow glow-1"></div>
    <div class="container position-relative z-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contato</li>
            </ol>
        </nav>
        <h1 class="page-title text-center text-lg-start mt-3">Fale Conosco</h1>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="section-padding position-relative">
    <div class="container">
        <div class="row justify-content-between gy-5">
            <!-- Contact Details Card Column -->
            <div class="col-lg-5" data-aos="fade-right">
                <span class="section-tag">Canais de Atendimento</span>
                <h2 class="section-title">Estamos prontos para atender você.</h2>
                <p class="section-subtitle mb-4">
                    Escolha a melhor forma de entrar em contato conosco. Nossa equipe técnica está pronta para responder suas dúvidas tributárias, fiscais e societárias com agilidade.
                </p>
                
                <!-- Contact Details List -->
                <div class="d-flex flex-column gap-3 mb-4">
                    <!-- WhatsApp -->
                    <div class="d-flex align-items-center gap-3 p-3 rounded-4 glass-panel shadow-sm">
                        <div class="card-icon-wrapper bg-success m-0" style="width: 48px; height: 48px; font-size: 1.25rem;">
                            <i class="fa-brands fa-whatsapp text-white"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block small" style="font-size: 0.75rem;">WhatsApp Corporativo</span>
                            <a href="<?= whatsapp('Olá! Estou entrando em contato pelo site.') ?>" target="_blank" class="fw-bold fs-6">
                                <?= $whatsapp; ?>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Phone -->
                    <div class="d-flex align-items-center gap-3 p-3 rounded-4 glass-panel shadow-sm">
                        <div class="card-icon-wrapper bg-primary m-0" style="width: 48px; height: 48px; font-size: 1.25rem;">
                            <i class="fa-solid fa-phone text-white"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block small" style="font-size: 0.75rem;">Telefone Fixo</span>
                            <a href="<?= phone_link($telefone); ?>" class="fw-bold fs-6">
                                <?= $telefone; ?>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="d-flex align-items-center gap-3 p-3 rounded-4 glass-panel shadow-sm">
                        <div class="card-icon-wrapper bg-primary m-0" style="width: 48px; height: 48px; font-size: 1.25rem;" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                            <i class="fa-regular fa-envelope text-white"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block small" style="font-size: 0.75rem;">E-mail de Contato</span>
                            <a href="mailto:<?= $email; ?>" class="fw-bold fs-6">
                                <?= $email; ?>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Address -->
                    <div class="d-flex align-items-start gap-3 p-3 rounded-4 glass-panel shadow-sm">
                        <div class="card-icon-wrapper bg-secondary m-0" style="width: 48px; height: 48px; font-size: 1.25rem;">
                            <i class="fa-solid fa-location-dot text-white"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block small" style="font-size: 0.75rem;">Nossa Sede</span>
                            <span class="fw-bold fs-6 d-block mb-1">
                                <?= $endereco; ?>
                            </span>
                            <span class="text-muted small">
                                <?= $bairro; ?> - <?= $cidade; ?> | CEP <?= $cep; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Map and Hours Column -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="glass-panel p-4 rounded-5 border border-light h-100 d-flex flex-column">
                    <h4 class="fw-bold mb-3"><i class="fa-solid fa-clock text-primary me-2"></i> Horário de Expediente</h4>
                    <p class="small text-body mb-4">
                        Nossa equipe técnica e comercial está disponível de segunda a sexta-feira, em horário comercial, para dar todo o suporte à sua empresa.
                    </p>
                    
                    <!-- Hours Grid -->
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="p-3 bg-light bg-opacity-25 rounded-3 border border-light">
                                <span class="text-body d-block small" style="font-size: 0.75rem;">Segunda a Quinta</span>
                                <span class="fw-bold text-dark">08:00 às 18:00</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light bg-opacity-25 rounded-3 border border-light">
                                <span class="text-body d-block small" style="font-size: 0.75rem;">Sexta-Feira</span>
                                <span class="fw-bold text-dark">08:00 às 17:00</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Map Display -->
                    <div class="flex-grow-1 rounded-4 overflow-hidden position-relative" style="min-height: 250px;">
                        <?php if(!empty($mapa_iframe)): ?>
                            <?= $mapa_iframe; ?>
                        <?php else: ?>
                            <!-- Fallback responsive styled Mock Map -->
                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-center p-4">
                                <i class="fa-solid fa-map-location-dot text-primary display-5 mb-3" style="opacity: 0.5;"></i>
                                <h6 class="fw-bold m-0"><?= $escritorio; ?></h6>
                                <p class="text-muted small mb-3"><?= $endereco; ?> - <?= $bairro; ?>, <?= $cidade; ?></p>
                                <a href="https://maps.google.com/?q=<?= urlencode($endereco . ' ' . $bairro . ' ' . $cidade); ?>" target="_blank" class="btn btn-sm btn-premium-solid py-2 px-3">
                                    <i class="fa-solid fa-directions me-2"></i> Ver Rotas no Google Maps
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
