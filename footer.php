<?php 
require_once("contents/utilitarios.php"); 
?>

<!-- FLOATING COOKIE PRIVACY BANNER -->
<div id="privacy-cookie-banner" class="privacy-banner glass-panel">
    <div class="banner-text">
        Nós utilizamos cookies e outras tecnologias semelhantes para melhorar a sua experiência em nossos serviços, personalizar publicidade e recomendar conteúdo de seu interesse. Ao utilizar nossos serviços, você concorda com tal monitoramento. Conheça a nossa <a href="<?= base_url('politica-privacidade') ?>">Política de Privacidade</a>.
    </div>
    <div class="banner-buttons">
        <button id="btn-decline-cookies" class="btn-decline">Recusar</button>
        <button id="btn-accept-cookies" class="btn-accept">Aceitar tudo</button>
    </div>
</div>

<!-- FOOTER SECTION (FUSION SAAS STYLE) -->
<footer class="position-relative">
    <div class="container py-8">
        <div class="row gy-5 justify-content-between">
            <!-- Brand & Description -->
            <div class="col-lg-4 text-center text-lg-start">
                <span class="fs-4 fw-bolder text-gradient mb-4 d-inline-block" style="font-family: 'Montserrat', sans-serif;">
                    <i class="fa-solid fa-calculator me-2"></i><?= $escritorio; ?>
                </span>
                <p class="small mb-4 text-white pe-lg-4">
                    <?= limitar_texto($descricao, 220); ?>
                </p>
                <div class="d-flex justify-content-center justify-content-lg-start mt-2">
                    <a href="https://facebook.com" target="_blank" class="icon-socialMedia" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://instagram.com" target="_blank" class="icon-socialMedia" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://linkedin.com" target="_blank" class="icon-socialMedia" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <!-- Utilitários Dinâmicos -->
            <div class="col-lg-5 text-center text-lg-start">
                <h2>Utilitários</h2>
                <ul class="nav-footer">
                    <?php foreach($utilitarios as $u): ?>
                        <li>
                            <a href="<?= $u['link']; ?>" target="_blank">
                                <?= $u['titulo']; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Contatos e Informações -->
            <div class="col-lg-3 text-center text-lg-start">
                <h2>Contato</h2>
                <div class="footer-contact-item justify-content-center justify-content-lg-start">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>
                        <?= $endereco; ?><br>
                        <?= $bairro; ?> - <?= $cidade; ?><br>
                        CEP <?= $cep; ?>
                    </span>
                </div>
                <div class="footer-contact-item justify-content-center justify-content-lg-start">
                    <i class="fa-brands fa-whatsapp"></i>
                    <a href="<?= whatsapp('Estou entrando em contato pelo site!') ?>" target="_blank">
                        <?= $whatsapp; ?>
                    </a>
                </div>
                <div class="footer-contact-item justify-content-center justify-content-lg-start">
                    <i class="fa-solid fa-phone"></i>
                    <a href="<?= phone_link($telefone); ?>">
                        <?= $telefone; ?>
                    </a>
                </div>
                <div class="footer-contact-item justify-content-center justify-content-lg-start">
                    <i class="fa-regular fa-envelope"></i>
                    <a href="mailto:<?= $email; ?>">
                        <?= $email; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright and LGPD -->
    <div class="footer-bottom">
        <div class="container text-center">
            <p class="mb-0">
                Copyright <i class="fa-regular fa-copyright mx-1"></i> <?= date("Y"); ?> <?= $escritorio; ?>. Todos os direitos reservados. 
                <span class="mx-2">|</span> 
                <a href="<?= base_url('politica-privacidade') ?>">Política de Privacidade</a>
                <span class="mx-2">|</span> 
                Desenvolvido por <a href="https://sitecontabil.com.br" target="_blank" class="fw-bold">Sitecontabil&reg;</a>
            </p>
        </div>
    </div>
</footer>

<!-- WhatsApp Floating Button -->
<a id="whatsapp" class="btn-whatsapp shadow" href="<?= whatsapp('Estou entrando em contato pelo site!') ?>" target="_blank" aria-label="Fale conosco no WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- FontAwesome e Scripts -->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.7.1/css/all.css">
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/swiper-bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.mask.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery-confirm.min.js') ?>"></script>
<script src="<?= base_url('assets/js/aos.js') ?>"></script>
<script src="<?= base_url('assets/js/script.min.js') ?>"></script>

</body>
</html>