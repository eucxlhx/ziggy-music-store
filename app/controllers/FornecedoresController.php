<?php

class FornecedoresController extends Controller
{
    public function __construct()
    {
        $this->exigirAdmin();
    }

    public function index(): void
    {
        $this->view('fornecedores/index', [
            'titulo'       => 'Fornecedores',
            'fornecedores' => (new Fornecedor())->listar(),
        ], 'admin');
    }

    public function novo(): void
    {
        $vazio = ['id' => '', 'nome' => '', 'cnpj' => '', 'telefone' => '', 'email' => '', 'cidade' => ''];
        $this->view('fornecedores/form', ['titulo' => 'Novo fornecedor', 'fornecedor' => $vazio, 'erros' => []], 'admin');
    }

    public function editar(): void
    {
        $fornecedor = (new Fornecedor())->buscarPorId($this->idDaUrl());
        if (!$fornecedor) $this->redirecionar('fornecedores/index');

        $this->view('fornecedores/form', ['titulo' => 'Editar fornecedor', 'fornecedor' => $fornecedor, 'erros' => []], 'admin');
    }

    public function salvar(): void
    {
        $f = new Fornecedor($_POST);
        $erros = [];

        if (strlen($f->nome) < 2) $erros[] = 'Informe o nome do fornecedor.';
        if (strlen(preg_replace('/\D/', '', $f->cnpj)) != 14) $erros[] = 'CNPJ precisa ter 14 números.';
        if ($f->email !== '' && !filter_var($f->email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
        if (!$erros && $f->cnpjExiste($f->cnpj, $f->id)) $erros[] = 'Esse CNPJ já está cadastrado.';

        if ($erros) {
            $this->view('fornecedores/form', [
                'titulo'     => $f->id ? 'Editar fornecedor' : 'Novo fornecedor',
                'fornecedor' => $_POST,
                'erros'      => $erros,
            ], 'admin');
            return;
        }

        if ($f->id) {
            $f->editar();
            mensagem('Fornecedor atualizado.');
        } else {
            $f->cadastrar();
            mensagem('Fornecedor cadastrado.');
        }
        $this->redirecionar('fornecedores/index');
    }

    public function excluir(): void
    {
        (new Fornecedor(['id' => $this->idDaUrl()]))->excluir();
        mensagem('Fornecedor excluído. Os produtos dele ficaram sem fornecedor.');
        $this->redirecionar('fornecedores/index');
    }
}
