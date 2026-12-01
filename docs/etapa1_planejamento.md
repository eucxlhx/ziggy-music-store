# Etapa 1 - Planejamento, modelagem e banco de dados

**Projeto:** Ziggy Music Store
**Tema:** loja de instrumentos musicais

## 1. Tema escolhido

Escolhemos uma loja de instrumentos musicais porque é um tipo de loja que tem bastante variedade de produto (instrumento, peça, acessório), tem categorias bem definidas e precisa de controle de estoque, já que muitos itens são caros e ficam com poucas unidades.

A loja é fictícia e se chama **Ziggy Music Store**.

## 2. Descrição do sistema

Sistema web com uma vitrine pública e um painel administrativo.

Na vitrine o visitante vê os produtos em destaque e a lista completa, pode buscar pelo nome ou marca, filtrar por categoria e abrir os detalhes do produto (preço, parcelamento, estoque e descrição). Para fechar uma compra ele precisa ter cadastro. O cliente monta um carrinho, finaliza o pedido e depois acompanha o status em "Meus pedidos".

No painel, os funcionários da loja cadastram e mantêm os produtos, as categorias e os fornecedores, veem os clientes cadastrados e cuidam dos pedidos (mudar status, cancelar, lançar pedido feito no balcão). O administrador, além disso, cadastra quem pode acessar o painel.

### Atores

- **Visitante:** vê a loja, busca produtos, monta carrinho, se cadastra.
- **Cliente:** tudo do visitante + finalizar pedido e ver os próprios pedidos.
- **Funcionário:** acessa o painel e gerencia produtos, categorias, fornecedores, clientes e pedidos.
- **Administrador:** tudo do funcionário + gerenciar usuários do painel.

## 3. Regras de negócio

| Nº | Regra |
|----|-------|
| RN01 | Só usuários cadastrados na tabela `usuarios` acessam o painel administrativo. |
| RN02 | Apenas o nível **admin** pode cadastrar, editar ou excluir usuários do painel. |
| RN03 | O cliente pode navegar e montar o carrinho sem login, mas precisa estar logado para finalizar o pedido. |
| RN04 | Senhas (de clientes e usuários) são gravadas com `password_hash()` e conferidas com `password_verify()`. A senha precisa ter no mínimo 6 caracteres. |
| RN05 | Não podem existir dois clientes ou dois usuários com o mesmo e-mail, nem dois fornecedores com o mesmo CNPJ. |
| RN06 | Todo produto pertence a uma categoria. O fornecedor é opcional. |
| RN07 | O preço do produto deve ser maior que zero e o estoque não pode ser negativo. |
| RN08 | Não é possível vender mais unidades do que o estoque disponível. Produto com estoque zero aparece como "Esgotado" e não pode ir para o carrinho. |
| RN09 | Ao gravar um pedido, o estoque de cada produto é baixado. Se o pedido for cancelado ou excluído, o estoque volta. |
| RN10 | O pedido guarda o preço unitário do momento da compra, assim mudanças de preço depois não alteram pedidos antigos. |
| RN11 | Status possíveis do pedido: pendente, pago, enviado, entregue e cancelado. Um pedido cancelado não pode voltar para outro status. |
| RN12 | Não é permitido excluir: categoria com produtos, produto que já aparece em pedido e cliente que tem pedidos. |
| RN13 | O usuário logado não pode excluir a própria conta nem tirar o próprio nível de administrador. |
| RN14 | A imagem do produto deve ser JPG, PNG ou WEBP com até 2MB. |

## 4. Classes principais (CRUD)

1. **Usuario** - acesso ao painel
2. **Cliente** - compradores da loja
3. **Categoria** - tipo do instrumento/produto
4. **Fornecedor** - de quem a loja compra
5. **Produto** - instrumentos e acessórios
6. **Pedido** - compras feitas pelos clientes (com os itens)

## 5. Diagrama de classes UML

![Diagrama de classes](diagrama_classes.png)

O código fonte do diagrama (Mermaid) está em `diagrama_classes.mmd`.

## 6. Modelo do banco de dados

![Modelo do banco](modelo_banco.png)

Relacionamentos:

- Uma **categoria** tem vários **produtos** (1:N).
- Um **fornecedor** fornece vários **produtos** (1:N, opcional).
- Um **cliente** faz vários **pedidos** (1:N).
- Um **pedido** tem vários **produtos** e um produto pode estar em vários pedidos (N:N), resolvido pela tabela **itens_pedido**, que guarda também a quantidade e o preço unitário.

## 7. Script SQL

O script completo fica em `database/ziggy.sql` e contém:

- criação do banco `ziggy` (utf8mb4);
- criação das 7 tabelas com chaves primárias (`AUTO_INCREMENT`);
- chaves estrangeiras (`fk_produto_categoria`, `fk_produto_fornecedor`, `fk_pedido_cliente`, `fk_item_pedido`, `fk_item_produto`);
- campos `UNIQUE` para e-mail e CNPJ;
- dados iniciais: 2 usuários, 3 clientes, 6 categorias, 3 fornecedores, 15 produtos e 4 pedidos com itens.

## Segundo Ato e kits

Anúncios pertencem ao cliente. A publicação depende do painel. Alterações voltam para análise. A venda encerra a exibição pública. Os kits permitem escolher itens disponíveis e usam o estoque dos produtos individuais.
