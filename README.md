# SkyTech – Sistema de Chamados de TI

Sistema web de chamados de tecnologia da informação, desenvolvido como Trabalho de Conclusão de Curso (TCC) do curso Técnico em Informática da EEEP Dr. Solon Tavares.

Ele organiza o registro, o atendimento e o acompanhamento dos problemas de TI de uma organização: cada pedido vira um chamado, com número, setor, responsável, situação e histórico de comentários.

## O problema que resolve

Em muitas escolas e pequenas empresas, os problemas de computador são avisados pelo corredor, por mensagem ou por telefone. Ninguém sabe se o pedido foi visto, quem vai resolver ou se já foi resolvido. O SkyTech centraliza esses pedidos e deixa todo o histórico registrado.

## Funcionalidades

- **Usuário:** entra no sistema, abre chamados informando categoria, setor, título, prioridade e descrição, acompanha os próprios chamados e comenta neles.
- **Técnico:** vê todos os chamados, assume um chamado (de forma atômica, sem que dois técnicos assumam o mesmo) e altera o status.
- **Administrador:** cadastra usuários, define perfis, ativa e desativa contas, redefine senhas e gerencia categorias e setores.
- **Sem cadastro público:** só o administrador cria contas, para que apenas pessoas da organização tenham acesso.
- **Recuperação de senha:** o usuário solicita, o administrador gera uma senha temporária e o usuário a troca no acesso seguinte.
- **Atualização automática** das telas de acompanhamento.

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Interface | HTML, CSS e JavaScript |
| Servidor | PHP 8.2 |
| Banco de dados | MariaDB (acesso com PDO) |
| Arquitetura | MVC com padrão DAO |
| Ambiente local | XAMPP |

## Segurança

- Senhas guardadas com `password_hash` e conferidas com `password_verify`.
- Consultas com PDO e parâmetros vinculados (evita injeção de SQL).
- Textos escapados com `htmlspecialchars` (evita XSS).
- Permissões conferidas no servidor a cada ação.
- Novo identificador de sessão a cada login.
- Contas desativadas em vez de apagadas, preservando o histórico.

## Estrutura do projeto

```
Chamado/
├── Model/        # entidades e classes DAO (acesso ao banco)
├── Controller/   # regras de negócio e validações
├── View/         # telas acessadas pelo navegador
├── public/       # CSS, imagens e JavaScript
└── sql/          # scripts do banco de dados
```

## Como executar

1. Instale o [XAMPP](https://www.apachefriends.org/) e inicie o **Apache** e o **MySQL/MariaDB**.
2. Copie a pasta do projeto para `htdocs` (por exemplo, `htdocs/Projetos/Chamado`).
3. No phpMyAdmin (`http://localhost/phpmyadmin`), importe o script `sistema_chamados_ti.sql` e depois execute o script de atualização `atualizacao_recuperacao_setor.sql`.
4. Confira os dados de conexão em `Model/Conexao.class.php` (banco `ChamadoTI`, usuário `root`, senha em branco por padrão).
5. Crie a primeira conta de administrador diretamente no banco, pois não há cadastro público. Gere o hash da senha:
   ```
   php -r "echo password_hash('SuaSenha', PASSWORD_DEFAULT);"
   ```
   e execute no phpMyAdmin:
   ```sql
   INSERT INTO usuario (nome, email, senha, tipo)
   VALUES ('Administrador', 'admin@exemplo.com', 'COLE_O_HASH', 'administrador');
   ```
6. Acesse `http://localhost/Projetos/Chamado/View/Login.php` e entre com essa conta. As demais contas são cadastradas pelo administrador em **Gerenciar usuários**.

## Capturas de tela

> Adicione as imagens na pasta `docs/` e ajuste os nomes abaixo.

![Tela de login](docs/login.png)
![Abertura de chamado](docs/abrir-chamado.png)
![Atendimento do técnico](docs/atendimento.png)
![Gerenciamento de usuários](docs/usuarios.png)

## Documentação

O relatório completo do TCC traz os requisitos, os diagramas (casos de uso, entidade-relacionamento, classes, estados e sequência), o manual operacional e os testes.

## Murilo M.

**Murilo Martins**
Técnico em Informática – EEEP Dr. Solon Tavares, Guaíba/RS
LinkedIn: _adicione o seu link aqui_
