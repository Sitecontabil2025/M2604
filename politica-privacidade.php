<?php 
$titulo_pagina = "Política de Privacidade";
include 'header.php';
?>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="ambient-glow glow-1"></div>
    <div class="container position-relative z-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Política de Privacidade</li>
            </ol>
        </nav>
        <h1 class="page-title text-center text-lg-start mt-3">Política de Privacidade</h1>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="fade-up">
                <div class="glass-panel p-4 p-md-5 rounded-5 border border-light">
                    <p class="text-muted mb-4">Última atualização: 28 de maio de 2026</p>
                    
                    <h3 class="fw-bold mt-4 mb-3">1. Introdução</h3>
                    <p class="text-muted">
                        A privacidade dos nossos clientes e visitantes é de extrema importância para o <?= $escritorio ?>. Esta Política de Privacidade descreve como coletamos, usamos, armazenamos e protegemos suas informações pessoais em total conformidade com a Lei Geral de Proteção de Dados (LGPD - Lei nº 13.709/2018).
                    </p>
                    
                    <h3 class="fw-bold mt-4 mb-3">2. Coleta de Informações</h3>
                    <p class="text-muted">
                        Coletamos informações necessárias para a prestação de nossos serviços de contabilidade e assessoria, incluindo:
                    </p>
                    <ul class="text-muted mb-4">
                        <li><strong>Dados Cadastrais:</strong> Nome completo, CPF, RG, endereço, e-mail e telefones de contato.</li>
                        <li><strong>Dados Empresariais:</strong> Razão social, CNPJ, faturamento, certidões negativas e movimentações fiscais/contábeis.</li>
                        <li><strong>Dados de Navegação (Cookies):</strong> IP, páginas visitadas e dados do dispositivo para fins analíticos e de otimização de navegação.</li>
                    </ul>
                    
                    <h3 class="fw-bold mt-4 mb-3">3. Uso das Informações</h3>
                    <p class="text-muted">
                        Suas informações são utilizadas estritamente para as seguintes finalidades:
                    </p>
                    <ul class="text-muted mb-4">
                        <li>Fins contratuais e execução dos serviços de contabilidade acordados.</li>
                        <li>Cumprimento de obrigações legais perante órgãos do Fisco, Receita Federal, Previdência e Ministério do Trabalho.</li>
                        <li>Atendimento e suporte direto às solicitações enviadas através de nossos canais oficiais de comunicação.</li>
                    </ul>
                    
                    <h3 class="fw-bold mt-4 mb-3">4. Proteção de Dados e Armazenamento</h3>
                    <p class="text-muted">
                        Adotamos rígidas medidas de segurança técnicas e administrativas para proteger seus dados contra acessos não autorizados, perdas ou alterações ilícitas. Todos os dados sensíveis da sua empresa são guardados em servidores seguros, com criptografia e controle restrito de acesso interno.
                    </p>
                    
                    <h3 class="fw-bold mt-4 mb-3">5. Uso de Cookies</h3>
                    <p class="text-muted">
                        Nosso site utiliza cookies para personalizar e melhorar sua experiência de navegação. Você tem total controle sobre a aceitação de cookies e pode gerenciar suas preferências no banner flutuante em nosso site ou nas configurações do seu próprio navegador.
                    </p>
                    
                    <h3 class="fw-bold mt-4 mb-3">6. Seus Direitos</h3>
                    <p class="text-muted">
                        Nos termos da LGPD, você possui direitos garantidos de acesso, retificação, exclusão, limitação de processamento e portabilidade de seus dados pessoais. Se desejar exercer qualquer um desses direitos, entre em contato conosco diretamente pelo e-mail <a href="mailto:<?= $email ?>" class="text-primary font-weight-bold"><?= $email ?></a>.
                    </p>
                    
                    <h3 class="fw-bold mt-4 mb-3">7. Alterações Nesta Política</h3>
                    <p class="text-muted mb-0">
                        O <?= $escritorio ?> reserva-se o direito de atualizar ou alterar esta Política de Privacidade a qualquer momento, visando adequação legal. Recomendamos que esta página seja visitada periodicamente para verificar possíveis alterações.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
