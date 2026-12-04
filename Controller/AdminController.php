<?php

require_once __DIR__ . '/../Model/Usuario.class.php';
require_once __DIR__ . '/../Model/UsuarioDAO.class.php';
require_once __DIR__ . '/../Model/CategoriaDAO.class.php';
require_once __DIR__ . '/../Model/SetorDAO.class.php';

// CONTROLLER da área do administrador. Toda ação confere, no servidor,
// se quem pediu é mesmo administrador.
class AdminController
{
    const TIPOS = ['usuario', 'tecnico', 'administrador'];

    public function ehAdmin($tipo): bool
    {
        return $tipo === 'administrador';
    }

    private function negado(): array
    {
        return ['sucesso' => false, 'erros' => ['Apenas administradores podem fazer isso.']];
    }

    // ---------- USUÁRIOS ----------

    public function listarUsuarios($tipo): array
    {
        if (!$this->ehAdmin($tipo)) {
            return [];
        }

        $dao = new UsuarioDAO();
        return $dao->listarTodos();
    }

    // Muda o tipo de um usuário. $usuarioId e $tipo são de quem está logado (sessão).
    public function alterarTipo($alvoId, $novoTipo, $usuarioId, $tipo): array
    {
        if (!$this->ehAdmin($tipo)) {
            return $this->negado();
        }

        if (!in_array($novoTipo, self::TIPOS, true)) {
            return ['sucesso' => false, 'erros' => ['Tipo inválido.']];
        }

        // O administrador não mexe na própria conta. Assim o sistema
        // nunca fica sem nenhum administrador.
        if ((int) $alvoId === (int) $usuarioId) {
            return ['sucesso' => false, 'erros' => ['Você não pode alterar o seu próprio tipo.']];
        }

        $dao = new UsuarioDAO();
        if (!$dao->buscarPorId((int) $alvoId)) {
            return ['sucesso' => false, 'erros' => ['Usuário não encontrado.']];
        }

        if (!$dao->atualizarTipo((int) $alvoId, $novoTipo)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível alterar o tipo. Tente novamente.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }

    // Ativa ou desativa um usuário.
    public function alterarAtivo($alvoId, $ativo, $usuarioId, $tipo): array
    {
        if (!$this->ehAdmin($tipo)) {
            return $this->negado();
        }

        if ((int) $alvoId === (int) $usuarioId) {
            return ['sucesso' => false, 'erros' => ['Você não pode desativar a sua própria conta.']];
        }

        $dao = new UsuarioDAO();
        if (!$dao->buscarPorId((int) $alvoId)) {
            return ['sucesso' => false, 'erros' => ['Usuário não encontrado.']];
        }

        if (!$dao->atualizarAtivo((int) $alvoId, $ativo ? 1 : 0)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível alterar a situação do usuário.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }

    // ---------- CRIAR USUÁRIO / SENHA / SETOR (só administrador) ----------

    // Senha temporária de 10 caracteres, sem letras/números parecidos (0/O, 1/l/I).
    private function gerarSenhaTemporaria(): string
    {
        $letras = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        $senha  = '';
        for ($i = 0; $i < 10; $i++) {
            $senha .= $letras[random_int(0, strlen($letras) - 1)];
        }
        return $senha;
    }

    // Cria a conta já com senha temporária. Devolve a senha em 'senha' para ser
    // mostrada UMA vez ao administrador (no banco só fica o hash).
    public function criarUsuario(array $dados, $tipo): array
    {
        if (!$this->ehAdmin($tipo)) {
            return $this->negado();
        }

        $nome  = trim($dados['nome'] ?? '');
        $email = trim($dados['email'] ?? '');
        $papel = $dados['tipo'] ?? 'usuario';

        $erros = [];
        if (mb_strlen($nome) < 3) {
            $erros[] = 'O nome deve ter pelo menos 3 caracteres.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Informe um e-mail válido.';
        }
        if (!in_array($papel, self::TIPOS, true)) {
            $erros[] = 'Tipo inválido.';
        }
        if ($erros) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        $dao = new UsuarioDAO();
        if ($dao->buscarPorEmail($email)) {
            return ['sucesso' => false, 'erros' => ['Este e-mail já está cadastrado.']];
        }

        $temporaria = $this->gerarSenhaTemporaria();

        $usuario = new Usuario();
        $usuario->setNome($nome);
        $usuario->setEmail($email);
        $usuario->setSenha(password_hash($temporaria, PASSWORD_DEFAULT));
        $usuario->setTipo($papel);
        $usuario->setTrocarSenha(1);

        if (!$dao->inserir($usuario)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível criar o usuário. Tente novamente.']];
        }

        return ['sucesso' => true, 'erros' => [], 'senha' => $temporaria, 'email' => $email, 'nome' => $nome];
    }

    // Gera nova senha temporária para quem esqueceu a dela.
    public function redefinirSenha($alvoId, $tipo): array
    {
        if (!$this->ehAdmin($tipo)) {
            return $this->negado();
        }

        $dao  = new UsuarioDAO();
        $alvo = $dao->buscarPorId((int) $alvoId);
        if (!$alvo) {
            return ['sucesso' => false, 'erros' => ['Usuário não encontrado.']];
        }

        $temporaria = $this->gerarSenhaTemporaria();

        if (!$dao->redefinirSenha((int) $alvoId, password_hash($temporaria, PASSWORD_DEFAULT))) {
            return ['sucesso' => false, 'erros' => ['Não foi possível redefinir a senha.']];
        }

        return ['sucesso' => true, 'erros' => [], 'senha' => $temporaria, 'email' => $alvo['email'], 'nome' => $alvo['nome']];
    }

    // ---------- CATEGORIAS ----------

    public function listarCategorias(): array
    {
        $dao = new CategoriaDAO();
        return $dao->listar();
    }

    // Valida o nome. Devolve a lista de erros (vazia se estiver tudo certo).
    private function validarNomeCategoria($nome, $idAtual = null): array
    {
        if ($nome === '') {
            return ['Informe o nome da categoria.'];
        }

        if (mb_strlen($nome) < 3 || mb_strlen($nome) > 50) {
            return ['O nome da categoria deve ter entre 3 e 50 caracteres.'];
        }

        $dao = new CategoriaDAO();
        $existente = $dao->buscarPorNome($nome);
        if ($existente && (int) $existente['id_pk'] !== (int) $idAtual) {
            return ['Já existe uma categoria com esse nome.'];
        }

        return [];
    }

    public function cadastrarCategoria($nome, $tipo): array
    {
        if (!$this->ehAdmin($tipo)) {
            return $this->negado();
        }

        $nome  = trim($nome);
        $erros = $this->validarNomeCategoria($nome);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        $dao = new CategoriaDAO();
        if (!$dao->inserir($nome)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível cadastrar a categoria.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }

    public function renomearCategoria($id, $nome, $tipo): array
    {
        if (!$this->ehAdmin($tipo)) {
            return $this->negado();
        }

        if ((int) $id <= 0) {
            return ['sucesso' => false, 'erros' => ['Categoria inválida.']];
        }

        $nome  = trim($nome);
        $erros = $this->validarNomeCategoria($nome, $id);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        $dao = new CategoriaDAO();
        if (!$dao->renomear((int) $id, $nome)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível renomear a categoria.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }

    // ---------- SETORS ----------

    public function listarSetores(): array
    {
        $dao = new SetorDAO();
        return $dao->listar();
    }

    // Valida o nome. Devolve a lista de erros (vazia se estiver tudo certo).
    private function validarNomeSetor($nome, $idAtual = null): array
    {
        if ($nome === '') {
            return ['Informe o nome do setor.'];
        }

        if (mb_strlen($nome) < 2 || mb_strlen($nome) > 50) {
            return ['O nome do setor deve ter entre 2 e 50 caracteres.'];
        }

        $dao = new SetorDAO();
        $existente = $dao->buscarPorNome($nome);
        if ($existente && (int) $existente['id_pk'] !== (int) $idAtual) {
            return ['Já existe um setor com esse nome.'];
        }

        return [];
    }

    public function cadastrarSetor($nome, $tipo): array
    {
        if (!$this->ehAdmin($tipo)) {
            return $this->negado();
        }

        $nome  = trim($nome);
        $erros = $this->validarNomeSetor($nome);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        $dao = new SetorDAO();
        if (!$dao->inserir($nome)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível cadastrar o setor.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }

    public function renomearSetor($id, $nome, $tipo): array
    {
        if (!$this->ehAdmin($tipo)) {
            return $this->negado();
        }

        if ((int) $id <= 0) {
            return ['sucesso' => false, 'erros' => ['Setor inválido.']];
        }

        $nome  = trim($nome);
        $erros = $this->validarNomeSetor($nome, $id);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        $dao = new SetorDAO();
        if (!$dao->renomear((int) $id, $nome)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível renomear o setor.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }
}