<?php

class AuthController extends Controller
{
    /*
     * Login unico: primeiro procura nos usuarios do painel,
     * se nao achar procura nos clientes da loja.
     */
    public function login(): void
    {
        if (isset($_SESSION['usuario_id'])) $this->redirecionar('admin/index');
        if (isset($_SESSION['cliente_id'])) $this->redirecionar('home/index');

        $erro = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';

            if ($email === '' || $senha === '') {
                $erro = 'Preencha e-mail e senha.';
            } else {
                $usuario = (new Usuario())->autenticar($email, $senha);

                if ($usuario) {
                    session_regenerate_id(true);
                    $_SESSION['usuario_id']    = $usuario['id'];
                    $_SESSION['usuario_nome']  = $usuario['nome'];
                    $_SESSION['usuario_nivel'] = $usuario['nivel'];
                    $this->redirecionar('admin/index');
                }

                $cliente = (new Cliente())->autenticar($email, $senha);

                if ($cliente) {
                    session_regenerate_id(true);
                    $_SESSION['cliente_id']   = $cliente['id'];
                    $_SESSION['cliente_nome'] = $cliente['nome'];

                    // se veio do carrinho volta pra la
                    if (!empty($_SESSION['carrinho'])) {
                        $this->redirecionar('carrinho/index');
                    }
                    $this->redirecionar('home/index');
                }

                $erro = 'E-mail ou senha incorretos.';
            }
        }

        $this->view('auth/login', ['titulo' => 'Entrar', 'erro' => $erro, 'email' => $email]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        session_start();
        mensagem('Você saiu da sua conta.');
        $this->redirecionar('home/index');
    }

    // cadastro de cliente pela propria loja
    public function cadastro(): void
    {
        $erros = [];
        $dados = ['nome' => '', 'email' => '', 'telefone' => '', 'cidade' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $_POST;
            $cliente = new Cliente($_POST);

            if (strlen($cliente->nome) < 3)                          $erros[] = 'Informe seu nome completo.';
            if (!filter_var($cliente->email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
            if (strlen(preg_replace('/\D/', '', $cliente->telefone)) < 10) $erros[] = 'Telefone inválido (coloque o DDD).';
            if (strlen($cliente->senha) < 6)                         $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
            if ($cliente->senha !== ($_POST['confirma_senha'] ?? '')) $erros[] = 'As senhas não conferem.';

            if (!$erros && $cliente->emailExiste($cliente->email)) {
                $erros[] = 'Já existe uma conta com esse e-mail.';
            }

            if (!$erros && $cliente->cadastrar()) {
                // ja deixa logado depois de cadastrar
                session_regenerate_id(true);
                $_SESSION['cliente_id']   = $cliente->id;
                $_SESSION['cliente_nome'] = $cliente->nome;
                mensagem('Cadastro feito! Bem-vindo(a), ' . explode(' ', $cliente->nome)[0] . '.');
                $this->redirecionar('home/index');
            }
        }

        $this->view('auth/cadastro', ['titulo' => 'Criar conta', 'erros' => $erros, 'dados' => $dados]);
    }
}
