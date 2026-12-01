<?php

// CRUD de clientes no painel (o cliente tambem pode se cadastrar sozinho pela loja)
class ClientesController extends Controller
{
    public function __construct()
    {
        $this->exigirAdmin();
    }

    public function index(): void
    {
        $this->view('clientes/index', [
            'titulo'   => 'Clientes',
            'clientes' => (new Cliente())->listar(),
        ], 'admin');
    }

    public function novo(): void
    {
        $vazio = ['id' => '', 'nome' => '', 'email' => '', 'telefone' => '', 'cidade' => ''];
        $this->view('clientes/form', ['titulo' => 'Novo cliente', 'cliente' => $vazio, 'erros' => []], 'admin');
    }

    public function editar(): void
    {
        $cliente = (new Cliente())->buscarPorId($this->idDaUrl());
        if (!$cliente) $this->redirecionar('clientes/index');

        $this->view('clientes/form', ['titulo' => 'Editar cliente', 'cliente' => $cliente, 'erros' => []], 'admin');
    }

    public function salvar(): void
    {
        $c = new Cliente($_POST);
        $erros = [];

        if (strlen($c->nome) < 3) $erros[] = 'Informe o nome.';
        if (!filter_var($c->email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
        if (strlen(preg_replace('/\D/', '', $c->telefone)) < 10) $erros[] = 'Telefone inválido.';

        // no cadastro a senha e obrigatoria, na edicao so se quiser trocar
        if (!$c->id && strlen($c->senha) < 6) $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
        if ($c->id && $c->senha !== '' && strlen($c->senha) < 6) $erros[] = 'A nova senha precisa ter pelo menos 6 caracteres.';

        if (!$erros && $c->emailExiste($c->email, $c->id)) $erros[] = 'Esse e-mail já está em uso.';

        if ($erros) {
            $this->view('clientes/form', [
                'titulo'  => $c->id ? 'Editar cliente' : 'Novo cliente',
                'cliente' => $_POST,
                'erros'   => $erros,
            ], 'admin');
            return;
        }

        if ($c->id) {
            $c->editar();
            mensagem('Cliente atualizado.');
        } else {
            $c->cadastrar();
            mensagem('Cliente cadastrado.');
        }
        $this->redirecionar('clientes/index');
    }

    public function excluir(): void
    {
        $id = $this->idDaUrl();
        $c = new Cliente(['id' => $id]);

        if ($c->temPedidos($id)) {
            mensagem('Não dá pra excluir cliente que tem pedidos.', 'erro');
        } else {
            $c->excluir();
            mensagem('Cliente excluído.');
        }
        $this->redirecionar('clientes/index');
    }
}
