<?php

require_once __DIR__ . '/../Model/Chamado.class.php';
require_once __DIR__ . '/../Model/ChamadoDAO.class.php';
require_once __DIR__ . '/../Model/CategoriaDAO.class.php';
require_once __DIR__ . '/../Model/SetorDAO.class.php';

// CONTROLLER: valida os formulários de chamado e decide o que fazer.
class ChamadoController
{
    // Categorias para montar o <select> da tela
    public function listarCategorias(): array
    {
        $dao = new CategoriaDAO();
        return $dao->listar();
    }

    // Setores para montar o <select> da tela
    public function listarSetores(): array
    {
        $dao = new SetorDAO();
        return $dao->listar();
    }

    // Chamados do usuário logado
    public function listarMeus($usuarioId): array
    {
        $dao = new ChamadoDAO();
        return $dao->listarPorUsuario($usuarioId);
    }

    // Quem pode atender chamados: técnicos e administradores
    public function podeAtender($tipo): bool
    {
        return in_array($tipo, ['tecnico', 'administrador'], true);
    }

    // Todos os chamados, só para quem pode atender
    public function listarTodos($tipo): array
    {
        if (!$this->podeAtender($tipo)) {
            return [];
        }

        $dao = new ChamadoDAO();
        return $dao->listarTodos();
    }

    // Recebe os dados do formulário ($_POST) e o id do usuário logado (vem da sessão).
    // Devolve ['sucesso' => true/false, 'erros' => [lista de mensagens]]
    public function abrir(array $dados, $usuarioId): array
    {
        $categoriaId = (int) ($dados['categoria'] ?? 0);
        $setorId     = (int) ($dados['setor'] ?? 0);
        $titulo      = trim($dados['titulo'] ?? '');
        $descricao   = trim($dados['descricao'] ?? '');
        $prioridade  = $dados['prioridade'] ?? '';

        $erros = [];

        // 1) Validação
        $categoriaValida = false;
        foreach ($this->listarCategorias() as $categoria) {
            if ((int) $categoria['id_pk'] === $categoriaId) {
                $categoriaValida = true;
                break;
            }
        }
        if (!$categoriaValida) {
            $erros[] = 'Selecione o tipo do problema.';
        }

        $setorValido = false;
        foreach ($this->listarSetores() as $setor) {
            if ((int) $setor['id_pk'] === $setorId) {
                $setorValido = true;
                break;
            }
        }
        if (!$setorValido) {
            $erros[] = 'Selecione o setor.';
        }

        if ($titulo === '') {
            $erros[] = 'Informe um título para o chamado.';
        } elseif (mb_strlen($titulo) < 5) {
            $erros[] = 'O título deve ter pelo menos 5 caracteres.';
        } elseif (mb_strlen($titulo) > 150) {
            $erros[] = 'O título pode ter no máximo 150 caracteres.';
        }

        if ($descricao === '') {
            $erros[] = 'Descreva o problema.';
        } elseif (mb_strlen($descricao) < 10) {
            $erros[] = 'A descrição deve ter pelo menos 10 caracteres.';
        }

        if (!in_array($prioridade, ['baixa', 'media', 'alta'], true)) {
            $erros[] = 'Selecione a prioridade.';
        }

        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        // 2) Monta a entidade. O usuário vem da sessão, nunca do formulário:
        // assim ninguém abre chamado em nome de outra pessoa.
        $chamado = new Chamado();
        $chamado->setUsuarioId($usuarioId);
        $chamado->setCategoriaId($categoriaId);
        $chamado->setSetorId($setorId);
        $chamado->setTitulo($titulo);
        $chamado->setDescricao($descricao);
        $chamado->setPrioridade($prioridade);

        // 3) Pede para a DAO gravar
        $dao = new ChamadoDAO();
        if (!$dao->inserir($chamado)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível abrir o chamado. Tente novamente.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }

    // Quem pode VER um chamado: o dono dele, e quem atende chamados
    // (técnicos e administradores).
    public function podeVer(array $chamado, $usuarioId, $tipo): bool
    {
        return (int) $chamado['usuario_fk'] === (int) $usuarioId || $this->podeAtender($tipo);
    }

    // Quem pode COMENTAR: o dono do chamado, o técnico responsável por ele
    // e o administrador. Chamado fechado não recebe mais comentários.
    public function podeComentar(array $chamado, $usuarioId, $tipo): bool
    {
        if ($chamado['status'] === 'fechado') {
            return false;
        }

        $ehDono    = (int) $chamado['usuario_fk'] === (int) $usuarioId;
        $ehTecnico = $chamado['tecnico_fk'] !== null
                     && (int) $chamado['tecnico_fk'] === (int) $usuarioId
                     && $this->podeAtender($tipo);

        return $ehDono || $ehTecnico || $tipo === 'administrador';
    }

    // Busca um chamado e diz se o usuário pode comentar nele.
    // Devolve ['chamado' => [...], 'pode_comentar' => true/false],
    // ou null se o chamado não existe ou o usuário não tem permissão para vê-lo.
    public function detalhar($chamadoId, $usuarioId, $tipo)
    {
        if ((int) $chamadoId <= 0) {
            return null;
        }

        $dao     = new ChamadoDAO();
        $chamado = $dao->buscarPorId((int) $chamadoId);

        if (!$chamado || !$this->podeVer($chamado, $usuarioId, $tipo)) {
            return null;
        }

        return [
            'chamado'       => $chamado,
            'pode_comentar' => $this->podeComentar($chamado, $usuarioId, $tipo),
        ];
    }

    // O técnico assume um chamado ainda sem responsável.
    public function assumir($chamadoId, $usuarioId, $tipo): array
    {
        if (!$this->podeAtender($tipo)) {
            return ['sucesso' => false, 'erros' => ['Você não tem permissão para atender chamados.']];
        }

        if ((int) $chamadoId <= 0) {
            return ['sucesso' => false, 'erros' => ['Chamado inválido.']];
        }

        $dao = new ChamadoDAO();
        if (!$dao->assumir((int) $chamadoId, $usuarioId)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível assumir: o chamado já tem um responsável ou não existe.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }

    // O técnico muda o status de um chamado que é dele.
    public function atualizarStatus($chamadoId, $status, $usuarioId, $tipo): array
    {
        if (!$this->podeAtender($tipo)) {
            return ['sucesso' => false, 'erros' => ['Você não tem permissão para atender chamados.']];
        }

        if ((int) $chamadoId <= 0) {
            return ['sucesso' => false, 'erros' => ['Chamado inválido.']];
        }

        if (!in_array($status, ['em_andamento', 'resolvido', 'fechado'], true)) {
            return ['sucesso' => false, 'erros' => ['Status inválido.']];
        }

        $dao = new ChamadoDAO();
        if (!$dao->atualizarStatus((int) $chamadoId, $status, $usuarioId)) {
            return ['sucesso' => false, 'erros' => ['Nada foi alterado. Confira se o chamado está atribuído a você e se o status é diferente do atual.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }
}