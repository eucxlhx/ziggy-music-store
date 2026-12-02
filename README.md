# Ziggy Music Store

Loja de instrumentos musicais e acessórios com catálogo público, compra por setlist e uma seção de usados chamada **Segundo Ato**. O projeto foi desenvolvido para a disciplina de Programação Web.

**Integrante:** Maria Fernanda Bicalho Veloso  
**Repositório:** [eucxlhx/ziggy-music-store](https://github.com/eucxlhx/ziggy-music-store)

![Página inicial da Ziggy com Bowie e o índice de categorias](docs/prints/01-home.png)

## Da capa do disco ao ingresso

A página inicial abre como um pôster de show. David Bowie ocupa o lado direito. À esquerda, a chamada *Let’s rock!* divide espaço com uma lista numerada de categorias. O vermelho do palco, as faixas de cores dos anos 70 e o raio de *Aladdin Sane* reaparecem pela loja. O título e os raios saltam ao passar o mouse ou tocar. As fontes ficam nos arquivos do projeto, inclusive a usada no seletor de estilos.

Na seção **Instrumento da semana**, o vinil fica no centro da composição e o instrumento aparece recortado sobre ele. A seta na borda avança para o próximo destaque. A rotação automática respeita a preferência de movimento reduzido. Cada destaque mostra preço, quantidade em estoque e um atalho para os detalhes.

![Violão folk centralizado no vinil, com a seta alinhada às faixas coloridas](docs/prints/15-instrumento.png)

No catálogo, cada instrumento tem uma capa de LP. No computador, o disco sai de trás da capa e gira ao passar o mouse. No celular, um toque na capa aciona o efeito. O nome do produto abre a página com descrição, marca, código, preço, parcelamento, estoque e escolha da quantidade. A identidade da loja segue até **Meus pedidos**, onde a compra aparece como um ingresso, e termina na assinatura do rodapé, *Ziggy Music Store by Fernanda Stardust*.

## Como encontrar um instrumento

O banco inicial traz **22 produtos em seis categorias**: violões, guitarras, contrabaixos, teclados, baterias e acessórios.

| Recurso | Como funciona |
|---|---|
| Busca por nome ou marca | Aceita partes do nome. Por exemplo, “Strato” encontra a Stratocaster e “Yamaha” reúne produtos da marca. |
| Filtro por categoria | A tracklist da abertura e o índice do catálogo levam à categoria escolhida. O índice também mostra quantos produtos estão cadastrados em cada uma. |
| Destaques da semana | A vitrine alterna entre os produtos marcados como destaque no painel. Os quatro instrumentos iniciais têm recortes próprios para a exibição sobre o vinil. |
| Selo “Aprovado por roqueiros” | Identifica até três produtos com mais unidades vendidas em pedidos pagos, enviados ou entregues. |
| Monte seu palco | A seleção por gênero abre um kit de peças disponíveis. O cliente escolhe o que deseja levar e acompanha a mudança no total. |
| Consultas no painel | A listagem de produtos permite combinar texto e categoria. Em pedidos, as abas filtram por pendente, pago, enviado, entregue ou cancelado. |

![Catálogo com capas de LP, preços, estoque e filtro lateral](docs/prints/17-catalogo.png)

### Monte seu palco

| Estilo | Composição inicial do kit |
|---|---|
| Glam | Guitarra Stratocaster, Jazz Bass, bateria acústica e pedal de overdrive |
| Punk | Guitarra Les Paul, Jazz Bass, bateria acústica e pedal de distorção |
| Blues | Guitarra semiacústica, amplificador e slide de vidro |
| Metal | Guitarra de sete cordas, amplificador, pedal duplo de bateria e distorção |

Cada peça aparece com seu preço e estoque. Quem já tem o baixo, por exemplo, pode desmarcá-lo antes de clicar em **Adicionar à setlist**. O total é recalculado na tela, e os produtos selecionados entram juntos no carrinho.

![Kit punk com seleção individual das peças e total da compra](docs/prints/16-kit.png)

## Conta, setlist e pedidos

1. O visitante pode explorar o catálogo e montar a setlist antes de entrar. O carrinho é guardado na sessão e permite alterar quantidades ou remover itens.
2. Para finalizar, o cliente entra na conta ou se cadastra pela loja com nome, e-mail, telefone e senha. O formulário também tem um campo para cidade.
3. Ao clicar em **Finalizar pedido**, o sistema confere o estoque e registra os itens, o preço unitário da compra e a observação, caso tenha sido preenchida.
4. Em **Meus pedidos**, o cliente acompanha número, data, valor, itens e situação do pedido.

## Segundo Ato

O Segundo Ato reúne peças usadas e instrumentos de coleção. A vitrine inicial tem uma Les Paul **Honeyburst**, em tributo a Jimmy Page, e um violão **Black Rose**, inspirado em Axl Rose.

Um cliente autenticado pode abrir **Anunciar meu instrumento**, enviar uma foto e informar nome, preço, estado de conservação e história da peça. O painel recebe o anúncio como pendente e permite aprovar ou recusar a publicação. Depois da aprovação, o comprador pode entrar em contato com o vendedor pelo e-mail do anúncio.

O proprietário pode editar o anúncio e reenviá-lo para análise. Ao marcar uma peça publicada como vendida, ela sai da vitrine pública. A negociação dos usados acontece diretamente entre os clientes. O catálogo da loja tem seu próprio fluxo de pedido e estoque.

![Segundo Ato com os instrumentos de coleção e o acesso para anunciar](docs/prints/13-segundo-ato.png)

## Painel administrativo

O painel usa indicadores inspirados nos medidores de uma mesa de som. O dashboard reúne total vendido, número de pedidos, produtos e clientes, vendas por mês, itens mais vendidos e últimos pedidos. A lista de estoque baixo destaca produtos com até três unidades e oferece acesso à edição para reposição.

![Dashboard com indicadores, pedidos e estoque baixo](docs/prints/07-dashboard.png)

O sistema implementa cadastro, consulta, edição e exclusão em **seis classes principais**.

| Classe | O que o painel gerencia |
|---|---|
| Produto | Nome, marca, descrição, categoria, fornecedor, preço, quantidade, imagem e presença nos destaques |
| Categoria | Grupos do catálogo e consulta da quantidade de produtos associados |
| Fornecedor | Dados de fornecimento, CNPJ e contato |
| Cliente | Contas de clientes, dados pessoais e contato |
| Pedido | Cliente, itens, quantidades, observação, total e status |
| Usuario | Contas de acesso ao painel e nível de permissão. Gestão restrita ao administrador |

### Regras de negócio

- O preço unitário é gravado no item do pedido. Uma alteração futura no catálogo preserva o valor da compra anterior.
- O pedido e a baixa de estoque são gravados em uma transação. Se uma peça estiver sem quantidade suficiente, a operação é desfeita.
- Cancelar um pedido devolve as unidades ao estoque. Um pedido cancelado não pode ser reaberto.
- As relações no banco preservam o histórico. Categorias com produtos, produtos presentes em pedidos e clientes com pedidos têm restrições de exclusão.
- O login identifica o perfil e encaminha o usuário para a área correspondente. O painel exige sessão autenticada. As senhas são gravadas com `password_hash()` e verificadas com `password_verify()`.
- Os formulários usam validações em JavaScript e no servidor. Entre os recursos de interface estão máscaras de telefone e CNPJ, confirmação de exclusão e prévia da foto no cadastro de produto.

## Tecnologias e organização

PHP 8 com programação orientada a objetos e arquitetura MVC, MySQL/MariaDB com acesso via PDO, HTML, CSS e JavaScript. O ambiente de execução local é o Apache do XAMPP.

| Caminho | Função |
|---|---|
| `index.php` | Ponto de entrada e roteamento. A rota `index.php?r=home/index` abre a vitrine. |
| `app/config/` e `app/core/` | Configuração do banco, conexão PDO, classes base de Model e Controller e funções compartilhadas |
| `app/models/` | Consultas, persistência e operações sobre as entidades |
| `app/controllers/` | Ações da loja e do painel, controle de acesso e seleção da tela apresentada |
| `app/views/` | Telas públicas e administrativas, formulários e layouts |
| `public/` | Estilos, fontes locais, JavaScript, imagens da identidade visual e uploads |
| `database/` | SQL de instalação e atualização dos dados da primeira edição |
| `docs/` | Planejamento, diagramas e capturas de tela |

## Como instalar e executar no XAMPP

1. Instale o XAMPP com PHP 8. No GitHub, use **Code > Download ZIP** e extraia o projeto.
2. Coloque os arquivos em `C:\xampp\htdocs\ziggy`. Confira se o caminho do arquivo principal ficou exatamente `C:\xampp\htdocs\ziggy\index.php`.
3. Abra o painel do XAMPP e inicie **Apache** e **MySQL**.
4. Abra o [phpMyAdmin](http://localhost/phpmyadmin/), entre em **Importar**, selecione [database/ziggy.sql](database/ziggy.sql) e execute. Em uma instalação nova, esse script cria o banco `ziggy`, as tabelas e os dados de demonstração.
5. Acesse a [Ziggy Music Store no localhost](http://localhost/ziggy/). Use **Entrar** para testar uma conta.

A configuração padrão usa o usuário local `root` com senha vazia. Se o seu MySQL usa outras credenciais, ajuste [app/config/config.php](app/config/config.php).

**Instalação existente.** Para atualizar os dados da primeira edição da Ziggy, use [database/atualizar_ziggy.sql](database/atualizar_ziggy.sql). Na instalação completa, as alterações desse script já estão incluídas em `ziggy.sql`. Ao atualizar os arquivos do projeto, preserve as imagens dos clientes em `public/uploads/`.

### Acessos de teste

| Perfil | Email | Senha |
|---|---|---|
| Cliente | `evandro@ziggymusic.test` | `77777` |
| Administrador | `freddy@mercury.com` | `88888` |
| Funcionário | `carlos@ziggymusic.test` | `func123` |

Na tela de login, clicar em **Cliente** ou **Administrador** preenche os campos. Depois, clique em **Entrar**. A gestão de usuários do painel exige o perfil de administrador.

![Tela de login com os dois perfis de acesso rápido](docs/prints/04-login.png)

## Diagrama de classes

```mermaid
classDiagram
    direction TB

    class Conexao {
        -PDO pdo
        +getConexao() PDO
    }
    class Model {
        <<abstract>>
        #PDO db
        +construct()
    }
    class Usuario {
        +int id
        +string nome
        +string email
        +string senha
        +string nivel
        +listar() array
        +buscarPorId(id) array
        +cadastrar() bool
        +editar() bool
        +excluir() bool
        +autenticar(email, senha) array
        +emailExiste(email) bool
    }
    class Cliente {
        +int id
        +string nome
        +string email
        +string telefone
        +string cidade
        +string senha
        +listar() array
        +buscarPorId(id) array
        +cadastrar() bool
        +editar() bool
        +excluir() bool
        +autenticar(email, senha) array
        +temPedidos(id) bool
    }
    class Categoria {
        +int id
        +string nome
        +string descricao
        +listar() array
        +buscarPorId(id) array
        +cadastrar() bool
        +editar() bool
        +excluir() bool
        +temProdutos(id) bool
    }
    class Fornecedor {
        +int id
        +string nome
        +string cnpj
        +string telefone
        +string email
        +string cidade
        +listar() array
        +buscarPorId(id) array
        +cadastrar() bool
        +editar() bool
        +excluir() bool
    }
    class Produto {
        +int id
        +int categoria_id
        +int fornecedor_id
        +string nome
        +string marca
        +string descricao
        +float preco
        +int estoque
        +string imagem
        +int destaque
        +listar(busca, categoria) array
        +listarDestaques() array
        +buscarPorId(id) array
        +cadastrar() bool
        +editar() bool
        +excluir() bool
        +baixarEstoque(id, qtd)
        +devolverEstoque(id, qtd)
        +estoqueBaixo() array
    }
    class Pedido {
        +int id
        +int cliente_id
        +string status
        +string observacao
        +array itens
        +listar(status) array
        +buscarPorId(id) array
        +buscarItens(id) array
        +cadastrar() int
        +editar() bool
        +excluir() bool
        +totalVendido() float
        +vendasPorMes() array
    }

    Model <|-- Usuario
    Model <|-- Cliente
    Model <|-- Categoria
    Model <|-- Fornecedor
    Model <|-- Produto
    Model <|-- Pedido
    Model ..> Conexao : usa

    Categoria "1" <-- "0..*" Produto : pertence
    Fornecedor "0..1" <-- "0..*" Produto : fornece
    Cliente "1" <-- "0..*" Pedido : faz
    Pedido "0..*" --> "1..*" Produto : itens_pedido
    Model <|-- Anuncio
    Cliente "1" <-- "0..*" Anuncio : publica
```

## Modelo do banco de dados

O banco tem oito tabelas. Cada pedido pertence a um cliente, e a tabela `itens_pedido` registra os produtos, as quantidades e os preços de cada compra. Um anúncio do Segundo Ato pertence ao cliente vendedor.

```mermaid
erDiagram
    usuarios {
        int id PK
        varchar nome
        varchar email UK
        varchar senha
        enum nivel
        timestamp created_at
    }
    clientes {
        int id PK
        varchar nome
        varchar email UK
        varchar telefone
        varchar cidade
        varchar senha
        timestamp created_at
    }
    categorias {
        int id PK
        varchar nome UK
        varchar descricao
    }
    fornecedores {
        int id PK
        varchar nome
        varchar cnpj UK
        varchar telefone
        varchar email
        varchar cidade
    }
    produtos {
        int id PK
        int categoria_id FK
        int fornecedor_id FK
        varchar nome
        varchar marca
        text descricao
        decimal preco
        int estoque
        varchar imagem
        tinyint destaque
    }
    pedidos {
        int id PK
        int cliente_id FK
        datetime data_pedido
        enum status
        decimal total
        varchar observacao
    }
    itens_pedido {
        int id PK
        int pedido_id FK
        int produto_id FK
        int quantidade
        decimal preco_unitario
    }

    categorias ||--o{ produtos : "tem"
    fornecedores |o--o{ produtos : "fornece"
    clientes ||--o{ pedidos : "faz"
    pedidos ||--|{ itens_pedido : "contem"
    produtos ||--o{ itens_pedido : "aparece em"
    clientes ||--o{ anuncios : publica
    anuncios {
        int id PK
        int cliente_id FK
        varchar nome
        decimal preco
        varchar estado
        text historia
        varchar imagem
        enum status
    }
```

O [planejamento da loja](docs/etapa1_planejamento.md) e o [script SQL completo](database/ziggy.sql) acompanham o projeto.
