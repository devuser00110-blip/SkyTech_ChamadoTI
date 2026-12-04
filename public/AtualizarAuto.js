setInterval(function () {
    var campos = document.querySelectorAll('input[type="text"], textarea');
    var digitando = Array.prototype.some.call(campos, function (c) {
        return c.value.trim() !== '';
    });
    var emSelect = document.activeElement && document.activeElement.tagName === 'SELECT';

    if (!digitando && !emSelect) {
       
        window
        .location.replace(window.location.href);
    }
}, 10000);

  //Atualiza a página a cada 10 segundos sem apagar o que o usuario esta digitando
 // replace(href) faz uma requisição GET nova. Assim, uma tela que veio de um POST
        // não pede para reenviar o formulário