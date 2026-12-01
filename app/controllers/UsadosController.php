<?php
class UsadosController extends Controller
{
    private function token(): string
    {
        return $_SESSION['anuncio_token'] ??= bin2hex(random_bytes(24));
    }

    private function validar(): void
    {
        if ($_SERVER['REQUEST_METHOD']!=='POST' || !hash_equals($this->token(),(string)($_POST['token']??''))) {
            http_response_code(403);
            exit('Solicitação inválida');
        }
    }

    public function index(): void
    {
        $this->listar(false);
    }

    public function painel(): void
    {
        $this->exigirAdmin();
        $this->listar(true);
    }

    private function listar(bool $painel): void
    {
        $cliente=(int)($_SESSION['cliente_id']??0);
        $this->view('usados/index',['titulo'=>'Segundo Ato','painel'=>$painel,'cliente'=>$cliente,'token'=>$this->token(),'anuncios'=>(new Anuncio())->listar($cliente,$painel)],$painel?'admin':'loja');
    }

    public function editar(): void
    {
        $this->exigirCliente();
        $id=$this->idDaUrl();
        $cliente=(int)$_SESSION['cliente_id'];
        $model=new Anuncio();
        $item=$id?$model->doCliente($id,$cliente):[];
        if ($id && (!$item || $item['status']==='vendido')) paginaNaoEncontrada();
        $erro='';
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $this->validar();
            $nome=trim($_POST['nome']??'');
            $preco=filter_var($_POST['preco']??'',FILTER_VALIDATE_FLOAT);
            $estado=$_POST['estado']??'';
            $historia=trim($_POST['historia']??'');
            $imagem=$item['imagem']??'';
            $foto=$_FILES['foto']??[];
            if (!$nome || strlen($nome)>120 || !$preco || $preco<=0 || $preco>99999999 || !in_array($estado,['Excelente','Bom','Com marcas'],true) || !$historia || strlen($historia)>4000) {
                $erro='Confira os dados do instrumento';
            } elseif (($foto['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE) {
                $tipo=($foto['error']===UPLOAD_ERR_OK && $foto['size']<=4000000)?(@getimagesize($foto['tmp_name'])['mime']??''):'';
                $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$tipo]??'';
                if (!$ext) $erro='Envie JPG, PNG ou WebP de até 4 MB';
                else {
                    $imagem=bin2hex(random_bytes(16)).'.'.$ext;
                    if (!move_uploaded_file($foto['tmp_name'],PASTA_UPLOADS.$imagem)) $erro='Falha ao salvar a foto';
                }
            } elseif (!$imagem) $erro='Escolha uma foto';
            if (!$erro) {
                $model->salvar($id,$cliente,[$nome,$preco,$estado,$historia,$imagem]);
                mensagem('Anúncio enviado para aprovação');
                $this->redirecionar('usados/index');
            }
            $item=array_merge($item,compact('nome','preco','estado','historia'));
        }
        $this->view('usados/form',['titulo'=>'Anunciar instrumento','item'=>$item,'token'=>$this->token(),'erro'=>$erro]);
    }

    public function status(): void
    {
        $this->validar();
        $status=$_POST['status']??'';
        if ($status==='vendido') $this->exigirCliente();
        elseif (in_array($status,['publicado','recusado'],true)) $this->exigirAdmin();
        else paginaNaoEncontrada();
        (new Anuncio())->decidir($this->idDaUrl(),$status,(int)($_SESSION['cliente_id']??0));
        $this->redirecionar($status==='vendido'?'usados/index':'usados/painel');
    }
}
