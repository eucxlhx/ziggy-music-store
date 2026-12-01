<?php

// usuarios que acessam o painel. So nivel admin pode gerenciar
class UsuariosController extends Controller
{
    public function __construct()
    {
        $this->exigirNivelAdmin();
    }

    public function index(): void
    {
        $this->view('usuarios/index', [
            'titulo'   => 'Usuários do sistema',
            'usuarios' => (new Usuario())->listar(),
        ], 'admin');
    }

    public function novo(): void
    {
        $vazio = ['id' => '', 'nome' => '', 'email' => '', 'nivel' => 'funcionario'];
        $this->view('usuarios/form', ['titulo' => 'Novo usuário', 'usuario' => $vazio, 'erros' => []], 'admin');
    }

    public function editar(): void
    {
        $usuario = (new Usuario())->buscarPorId($this->idDaUrl());
        if (!$usuario) $this->redirecionar('usuarios/index');

        $this->view('usuarios/form', ['titulo' => 'Editar usuário', 'usuario' => $usuario, 'erros' => []], 'admin');
    }

    public function salvar(): void
    {
        $u = new Usuario($_POST);
        $erros = [];

        if (strlen($u->nome) < 3) $erros[] = 'Informe o nome.';
        if (!filter_var($u->email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
        if (!$u->id && strlen($u->senha) < 6) $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
        if ($u->id && $u->senha !== '' && strlen($u->senha) < 6) $erros[] = 'A nova senha precisa ter pelo menos 6 caracteres.';
        if (!$erros && $u->emailExiste($u->email, $u->id)) $erros[] = 'Esse e-mail já está em uso.';

        // pra ninguem tirar o proprio acesso de admin sem querer
        if ($u->id === (int) $_SESSION['usuario_id'] && $u->nivel !== 'admin') {
            $erros[] = 'Você não pode tirar o seu próprio nível de administrador.';
        }

        if ($erros) {
            $this->view('usuarios/form', [
                'titulo'  => $u->id ? 'Editar usuário' : 'Novo usuário',
                'usuario' => $_POST,
                'erros'   => $erros,
            ], 'admin');
            return;
        }

        if ($u->id) {
            $u->editar();
            if ($u->id === (int) $_SESSION['usuario_id']) {
                $_SESSION['usuario_nome'] = $u->nome;
            }
            mensagem('Usuário atualizado.');
        } else {
            $u->cadastrar();
            mensagem('Usuário cadastrado.');
        }
        $this->redirecionar('usuarios/index');
    }

    public function excluir(): void
    {
        $id = $this->idDaUrl();

        if ($id === (int) $_SESSION['usuario_id']) {
            mensagem('Você não pode excluir o seu próprio usuário.', 'erro');
        } else {
            (new Usuario(['id' => $id]))->excluir();
            mensagem('Usuário excluído.');
        }
        $this->redirecionar('usuarios/index');
    }
}
