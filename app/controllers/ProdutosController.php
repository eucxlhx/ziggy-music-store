<?php

class ProdutosController extends Controller
{
    public function __construct()
    {
        $this->exigirAdmin();
    }

    public function index(): void
    {
        $busca = trim($_GET['busca'] ?? '');
        $cat = (int) ($_GET['categoria'] ?? 0);

        $this->view('produtos/index', [
            'titulo'     => 'Produtos',
            'produtos'   => (new Produto())->listar($busca, $cat),
            'categorias' => (new Categoria())->listar(),
            'busca'      => $busca,
            'cat'        => $cat,
        ], 'admin');
    }

    public function novo(): void
    {
        $vazio = [
            'id' => '', 'categoria_id' => '', 'fornecedor_id' => '', 'nome' => '', 'marca' => '',
            'descricao' => '', 'preco' => '', 'estoque' => 0, 'imagem' => '', 'destaque' => 0,
        ];
        $this->mostrarForm('Novo produto', $vazio);
    }

    public function editar(): void
    {
        $produto = (new Produto())->buscarPorId($this->idDaUrl());
        if (!$produto) $this->redirecionar('produtos/index');

        $this->mostrarForm('Editar produto', $produto);
    }

    public function salvar(): void
    {
        $dados = $_POST;
        $erros = [];
        $produtoModel = new Produto();

        // quando edita, pega a imagem que ja estava salva
        $antigo = !empty($dados['id']) ? $produtoModel->buscarPorId((int) $dados['id']) : null;
        $dados['imagem'] = $antigo['imagem'] ?? '';

        $produto = new Produto($dados);

        if (strlen($produto->nome) < 2)  $erros[] = 'Informe o nome do produto.';
        if ($produto->categoria_id <= 0) $erros[] = 'Escolha uma categoria.';
        if ($produto->preco <= 0)        $erros[] = 'O preço tem que ser maior que zero.';
        if ($produto->estoque < 0)       $erros[] = 'Estoque não pode ser negativo.';

        // upload da imagem (opcional)
        if (!$erros && !empty($_FILES['imagem']['name'])) {
            $resultado = $this->enviarImagem($_FILES['imagem']);
            if (str_starts_with($resultado, 'ERRO:')) {
                $erros[] = substr($resultado, 5);
            } else {
                // apaga a foto antiga pra nao acumular arquivo
                if ($produto->imagem && file_exists(PASTA_UPLOADS . $produto->imagem)) {
                    unlink(PASTA_UPLOADS . $produto->imagem);
                }
                $produto->imagem = $resultado;
            }
        }

        if ($erros) {
            $dados['destaque'] = $produto->destaque;
            $this->mostrarForm($produto->id ? 'Editar produto' : 'Novo produto', $dados, $erros);
            return;
        }

        if ($produto->id) {
            $produto->editar();
            mensagem('Produto atualizado.');
        } else {
            $produto->cadastrar();
            mensagem('Produto cadastrado.');
        }
        $this->redirecionar('produtos/index');
    }

    public function excluir(): void
    {
        $id = $this->idDaUrl();
        $model = new Produto(['id' => $id]);
        $produto = $model->buscarPorId($id);

        if (!$produto) {
            $this->redirecionar('produtos/index');
        }

        if ($model->temPedidos($id)) {
            mensagem('Esse produto já foi vendido e aparece em pedidos, por isso não pode ser excluído. Você pode zerar o estoque.', 'erro');
        } else {
            $model->excluir();
            if ($produto['imagem'] && file_exists(PASTA_UPLOADS . $produto['imagem'])) {
                unlink(PASTA_UPLOADS . $produto['imagem']);
            }
            mensagem('Produto excluído.');
        }
        $this->redirecionar('produtos/index');
    }

    private function mostrarForm(string $titulo, array $produto, array $erros = []): void
    {
        $this->view('produtos/form', [
            'titulo'       => $titulo,
            'produto'      => $produto,
            'erros'        => $erros,
            'categorias'   => (new Categoria())->listar(),
            'fornecedores' => (new Fornecedor())->listar(),
        ], 'admin');
    }

    /**
     * Valida e move a imagem pra pasta public/uploads.
     * Retorna o nome do arquivo ou "ERRO:mensagem"
     */
    private function enviarImagem(array $arquivo): string
    {
        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            return 'ERRO:Não foi possível enviar a imagem.';
        }
        if ($arquivo['size'] > 2 * 1024 * 1024) {
            return 'ERRO:A imagem pode ter no máximo 2MB.';
        }

        $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp'];

        // confere o tipo real do arquivo, nao so a extensao
        $tipo = mime_content_type($arquivo['tmp_name']);
        if (!in_array($ext, $permitidas) || !str_starts_with($tipo, 'image/')) {
            return 'ERRO:Envie uma imagem JPG, PNG ou WEBP.';
        }

        $nome = 'prod_' . uniqid() . '.' . $ext;
        if (!move_uploaded_file($arquivo['tmp_name'], PASTA_UPLOADS . $nome)) {
            return 'ERRO:Falha ao salvar a imagem no servidor.';
        }
        return $nome;
    }
}
