// ==========================================
// Luan - Parte 12: Menu lateral
// No computador o botão ☰ alterna entre menu grande e pequeno.
// No tablet e no celular ele abre o menu por cima da página.
// ==========================================
(function () {
    var corpo = document.body;
    var botao = document.getElementById('botaoMenu');
    var fundo = document.getElementById('fundoMenu');

    if (!botao) {
        return;
    }

    // descobre o tamanho da tela: grande, medio ou pequeno
    function tamanhoDaTela() {
        var largura = window.innerWidth;
        if (largura >= 1000) {
            return 'grande';
        }
        if (largura >= 600) {
            return 'medio';
        }
        return 'pequeno';
    }

    var tamanhoAtual = '';

    // ajusta o menu quando a tela muda de tamanho
    function ajustarMenu() {
        var tamanho = tamanhoDaTela();
        if (tamanho === tamanhoAtual) {
            return;
        }
        tamanhoAtual = tamanho;

        corpo.classList.remove('menu-aberto');

        // em tela média o menu começa pequeno (só ícones)
        if (tamanho === 'medio') {
            corpo.classList.add('menu-mini');
        } else {
            corpo.classList.remove('menu-mini');
        }
    }

    botao.addEventListener('click', function () {
        if (tamanhoDaTela() === 'grande') {
            corpo.classList.toggle('menu-mini');
        } else {
            corpo.classList.toggle('menu-aberto');
        }
    });

    // clicar no fundo escuro fecha o menu
    fundo.addEventListener('click', function () {
        corpo.classList.remove('menu-aberto');
    });

    // a tecla Esc também fecha
    document.addEventListener('keydown', function (evento) {
        if (evento.key === 'Escape') {
            corpo.classList.remove('menu-aberto');
        }
    });

    window.addEventListener('resize', ajustarMenu);
    ajustarMenu();
})();
