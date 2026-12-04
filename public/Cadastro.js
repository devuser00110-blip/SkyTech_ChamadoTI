// Validação no navegador: dá resposta imediata ao usuário.
// Atenção: ela NÃO substitui a validação do PHP, que continua sendo obrigatória.
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('form-cadastro');
    var listaErros = document.getElementById('erros-js');

    form.addEventListener('submit', function (evento) {
        var nome = document.getElementById('nome').value.trim();
        var email = document.getElementById('email').value.trim();
        var senha = document.getElementById('senha').value;
        var confirmar = document.getElementById('confirmar_senha').value;

        var erros = [];

        if (nome === '') {
            erros.push('Informe o nome.');
        } else if (nome.length < 3) {
            erros.push('O nome deve ter pelo menos 3 caracteres.');
        }

        if (email === '') {
            erros.push('Informe o e-mail.');
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            erros.push('Informe um e-mail válido.');
        }

        if (senha === '') {
            erros.push('Informe a senha.');
        } else if (senha.length < 6) {
            erros.push('A senha deve ter pelo menos 6 caracteres.');
        }

        if (senha !== confirmar) {
            erros.push('A confirmação da senha não confere.');
        }

        listaErros.innerHTML = '';

        if (erros.length > 0) {
            // Impede o envio do formulário e mostra as mensagens
            evento.preventDefault();
            erros.forEach(function (mensagem) {
                var item = document.createElement('li');
                item.textContent = mensagem;
                listaErros.appendChild(item);
            });
            listaErros.hidden = false;
        } else {
            listaErros.hidden = true;
        }
    });
});