<?php

require_once __DIR__ . '/../Model/Comentario.class.php';
require_once __DIR__ . '/../Model/ComentarioDAO.class.php';
require_once __DIR__ . '/ChamadoController.php';

// CONTROLLER: valida o comentário e confere as permissões antes de gravar.
class ComentarioController
{
    // Comentários de um chamado, para mostrar na tela
    public function listar($chamadoId): array
    {
        $dao = new ComentarioDAO();
        return $dao->listarPorChamado((int) $chamadoId);
    }

    // Recebe os dados do formulário ($_POST), o número do chamado e os dados
    // do usuário logado (que vêm da sessão).
    // Devolve ['sucesso' => true/false, 'erros' => [lista de mensagens]]
    public function comentar(array $dados, $chamadoId, $usuarioId, $tipo): array
    {
        // 1) Permissão: o usuário pode ver e comentar neste chamado?
        $chamadoController = new ChamadoController();
        $info = $chamadoController->detalhar($chamadoId, $usuarioId, $tipo);

        if ($info === null) {
            return ['sucesso' => false, 'erros' => ['Chamado não encontrado.']];
        }

        if (!$info['pode_comentar']) {
            return ['sucesso' => false, 'erros' => ['Você não pode comentar neste chamado.']];
        }

        // 2) Validação da mensagem
        $mensagem = trim($dados['mensagem'] ?? '');

        if ($mensagem === '') {
            return ['sucesso' => false, 'erros' => ['Escreva uma mensagem.']];
        }

        if (mb_strlen($mensagem) > 2000) {
            return ['sucesso' => false, 'erros' => ['A mensagem pode ter no máximo 2000 caracteres.']];
        }

        // 3) Monta a entidade. O autor vem da sessão, nunca do formulário.
        $comentario = new Comentario();
        $comentario->setChamadoId((int) $chamadoId);
        $comentario->setUsuarioId($usuarioId);
        $comentario->setMensagem($mensagem);

        // 4) Pede para a DAO gravar
        $dao = new ComentarioDAO();
        if (!$dao->inserir($comentario)) {
            return ['sucesso' => false, 'erros' => ['Não foi possível enviar o comentário. Tente novamente.']];
        }

        return ['sucesso' => true, 'erros' => []];
    }
}