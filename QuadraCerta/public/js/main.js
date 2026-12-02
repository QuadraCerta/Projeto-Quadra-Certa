// ==========================================
// Luan - Parte 12: Pequenos detalhes de interface
// - formulários com data-confirmar perguntam antes de enviar
// - avisos de sucesso somem sozinhos depois de alguns segundos
// ==========================================
document.addEventListener('DOMContentLoaded', function () {

    // pergunta "tem certeza?" antes de excluir/cancelar
    var formularios = document.querySelectorAll('form[data-confirmar]');
    for (var i = 0; i < formularios.length; i++) {
        formularios[i].addEventListener('submit', function (evento) {
            var pergunta = this.getAttribute('data-confirmar');
            if (!confirm(pergunta)) {
                evento.preventDefault();
            }
        });
    }

    // aviso de sucesso some depois de 5 segundos (o de erro fica)
    var aviso = document.querySelector('.aviso-sucesso');
    if (aviso) {
        setTimeout(function () {
            aviso.style.opacity = '0';
            setTimeout(function () {
                aviso.style.display = 'none';
            }, 500);
        }, 5000);
    }
});
