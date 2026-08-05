// Script: Premium UI Controls & Animations
const myItem = (el) => document.querySelector(el);

const Header = myItem('#mainNav')
const Hero = myItem('#hero');

function adjustBanner() {
    if (!Header || !Hero) return
    const headerHeight = Header.offsetHeight;
    Hero.style.setProperty("--headerHeight", `${headerHeight}px`);
}

window.addEventListener("load", adjustBanner);
window.addEventListener("resize", adjustBanner);

$(document).ready(function () {
    // 1. PHONE/CELULAR MASK
    var SPMaskBehavior = function (val) {
        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    },
        spOptions = {
            onKeyPress: function (val, e, field, options) {
                field.mask(SPMaskBehavior.apply({}, arguments), options);
            }
        };
    $('.celular-mask').mask(SPMaskBehavior, spOptions);

    // 2. FIXED NAVBAR GLASSMORPHISM ON SCROLL
    $(window).scroll(function () {
        if ($(this).scrollTop() > 40) {
            $('header').addClass('fixed-header');
        } else {
            $('header').removeClass('fixed-header');
        }
    });
    // Trigger scroll check on load
    if ($(window).scrollTop() > 40) {
        $('header').addClass('fixed-header');
    }

    // 3. LIGHT / DARK THEME TOGGLER
    const storedTheme = localStorage.getItem('sitecontabil-theme') || 'dark';
    $('html').attr('data-bs-theme', storedTheme);

    $('#theme-toggle').on('click', function () {
        const currentTheme = $('html').attr('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        $('html').attr('data-bs-theme', newTheme);
        localStorage.setItem('sitecontabil-theme', newTheme);
    });

    // 4. FLOATING PRIVACY/COOKIE BANNER CONTROL
    function setCookie(name, value, days) {
        var expires = "";
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

    function getCookie(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    // Show cookie consent if not already accepted
    if (!getCookie('cookie_aceito')) {
        setTimeout(function () {
            $('#privacy-cookie-banner').addClass('show-banner');
        }, 1500); // Elegant delayed popup
    }

    $('#btn-accept-cookies').on('click', function () {
        setCookie('cookie_aceito', '1', 30); // Save for 30 days
        $('#privacy-cookie-banner').removeClass('show-banner');
    });

    $('#btn-decline-cookies').on('click', function () {
        // Just hide for this session
        $('#privacy-cookie-banner').removeClass('show-banner');
    });

    // 5. INITIALIZE AOS ANIMATIONS
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-out-quad',
        offset: 80
    });

    // 6. CONTACT FORM SUBMIT (OPTIONAL FALLBACK)
    $loading = $.dialog({
        content: "Enviando sua mensagem",
        title: false,
        type: "green",
        theme: "modern",
        lazyOpen: true,
        closeIcon: false,
        icon: "fas fa-circle-notch fa-spin",
        buttons: false,
    });

    $('#formcontato').on('submit', function (e) {
        e.preventDefault();
        var dados = $(this).serialize();

        $.ajax({
            type: "POST",
            url: "enviar.php",
            data: dados,
            dataType: 'json',
            beforeSend: function () {
                $loading.open();
            },
            success: function (resposta) {
                var $icone = resposta.tipo == "green" ? "far fa-check-circle" : "fas fa-times";
                $.alert({
                    content: resposta.mensagem,
                    title: false,
                    type: resposta.tipo,
                    theme: "modern",
                    closeIcon: false,
                    icon: $icone,
                    buttons: {
                        ok: function () {
                            if (resposta.tipo == "green") {
                                location.reload();
                            }
                        }
                    }
                });
            },
            error: function () {
                $.alert({
                    content: "Um erro desconhecido aconteceu e sua mensagem não pôde ser enviada.",
                    title: false,
                    type: "red",
                    theme: "modern",
                    closeIcon: true,
                    icon: "fas fa-times",
                    buttons: {
                        ok: function () { }
                    }
                });
            },
            complete: function () {
                $loading.close();
            }
        });
        return false;
    });
});
