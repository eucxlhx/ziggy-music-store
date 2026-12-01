<?php

class CategoriasController extends Controller
{
    public function __construct()
    {
        $this->exigirAdmin();
    }

    public function index(): void
    {
        $this->view('categorias/index', [
            'titulo'     => 'Categorias',
            'categorias' => (new Categoria())->listar(),
        ], 'admin');
    }

    public function novo(): void
    {
        $this->view('categorias/form', [
            'titulo'    => 'Nova categoria',
            'categoria' => ['id' => '', 'nome' => '', 'descricao' => ''],
            'erros'     => [],
        ], 'admin');
    }

    public function editar(): void
    {
        $categoria = (new Categoria())->buscarPorId($this->idDaUrl());
        if (!$categoria) $this->redirecionar('categorias/index');

        $this->view('categorias/form', [
            'titulo'    => 'Editar categoria',
            'categoria' => $categoria,
            'erros'     => [],
        ], 'admin');
    }

    // salva tanto o cadastro novo quanto a edicao (depende se veio id)
    public function salvar(): void
    {
        $categoria = new Categoria($_POST);
        $erros = [];

        if (strlen($categoria->nome) < 2) {
            $erros[] = 'Informe o nome da categoria.';
        } elseif ($categoria->nomeExiste($categoria->nome, $categoria->id)) {
            $erros[] = 'Já existe uma categoria com esse nome.';
        }

        if ($erros) {
            $this->view('categorias/form', [
                'titulo'    => $categoria->id ? 'Editar categoria' : 'Nova categoria',
                'categoria' => $_POST,
                'erros'     => $erros,
            ], 'admin');
            return;
        }

        if ($categoria->id) {
            $categoria->editar();
            mensagem('Categoria atualizada.');
        } else {
            $categoria->cadastrar();
            mensagem('Categoria cadastrada.');
        }
        $this->redirecionar('categorias/index');
    }

    public function excluir(): void
    {
        $id = $this->idDaUrl();
        $categoria = new Categoria(['id' => $id]);

        if ($categoria->temProdutos($id)) {
            mensagem('Essa categoria tem produtos. Mude os produtos de categoria antes de excluir.', 'erro');
        } else {
            $categoria->excluir();
            mensagem('Categoria excluída.');
        }
        $this->redirecionar('categorias/index');
    }
}
