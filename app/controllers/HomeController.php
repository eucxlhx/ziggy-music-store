<?php

// Parte publica da loja (vitrine)
class HomeController extends Controller
{
    public function index(): void
    {
        $busca = trim($_GET['busca'] ?? '');
        $categoriaId = (int) ($_GET['categoria'] ?? 0);

        $produto = new Produto();
        $categoria = new Categoria();

        $this->view('home/index', [
            'titulo'      => 'Início',
            'destaques'   => ($busca === '' && $categoriaId === 0) ? $produto->listarDestaques() : [],
            'produtos'    => $produto->listar($busca, $categoriaId),
            'categorias'  => $categoria->listar(),
            'busca'       => $busca,
            'categoriaId' => $categoriaId,
        ]);
    }

    // pagina de detalhes de um produto
    public function produto(): void
    {
        $produto = (new Produto())->buscarPorId($this->idDaUrl());
        if (!$produto) {
            paginaNaoEncontrada();
        }

        $this->view('home/produto', [
            'titulo'     => $produto['nome'],
            'produto'    => $produto,
            'categorias' => (new Categoria())->listar(),
        ]);
    }
}
