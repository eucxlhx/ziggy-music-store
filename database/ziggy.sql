-- ============================================================
-- Ziggy Music Store - loja de instrumentos musicais
-- Script do banco de dados (MySQL / MariaDB)
-- Rodar no phpMyAdmin (aba SQL) ou pelo terminal:
--   mysql -u root < ziggy.sql
-- ============================================================

SET NAMES utf8mb4;

CREATE DATABASE ziggy
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE ziggy;

-- ----------------------------
-- usuarios (quem acessa o painel admin)
-- ----------------------------
CREATE TABLE usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    senha      VARCHAR(255) NOT NULL,
    nivel      ENUM('admin','funcionario') NOT NULL DEFAULT 'funcionario',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- clientes (se cadastram pela loja)
-- ----------------------------
CREATE TABLE clientes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    telefone   VARCHAR(20)  NOT NULL,
    cidade     VARCHAR(80),
    senha      VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- categorias
-- ----------------------------
CREATE TABLE categorias (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(60) NOT NULL UNIQUE,
    descricao VARCHAR(255)
) ENGINE=InnoDB;

-- ----------------------------
-- fornecedores
-- ----------------------------
CREATE TABLE fornecedores (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    nome     VARCHAR(100) NOT NULL,
    cnpj     VARCHAR(18)  NOT NULL UNIQUE,
    telefone VARCHAR(20),
    email    VARCHAR(150),
    cidade   VARCHAR(80)
) ENGINE=InnoDB;

-- ----------------------------
-- produtos
-- ----------------------------
CREATE TABLE produtos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id  INT NOT NULL,
    fornecedor_id INT NULL,
    nome          VARCHAR(120) NOT NULL,
    marca         VARCHAR(60),
    descricao     TEXT,
    preco         DECIMAL(10,2) NOT NULL,
    estoque       INT NOT NULL DEFAULT 0,
    imagem        VARCHAR(255),
    destaque      TINYINT(1) NOT NULL DEFAULT 0,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_produto_categoria  FOREIGN KEY (categoria_id)  REFERENCES categorias(id),
    CONSTRAINT fk_produto_fornecedor FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------
-- pedidos
-- ----------------------------
CREATE TABLE pedidos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id  INT NOT NULL,
    data_pedido DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status      ENUM('pendente','pago','enviado','entregue','cancelado') NOT NULL DEFAULT 'pendente',
    total       DECIMAL(10,2) NOT NULL DEFAULT 0,
    observacao  VARCHAR(255),
    CONSTRAINT fk_pedido_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB;

-- ----------------------------
-- itens_pedido (ligação N:N entre pedidos e produtos)
-- ----------------------------
CREATE TABLE itens_pedido (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id      INT NOT NULL,
    produto_id     INT NOT NULL,
    quantidade     INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_item_pedido  FOREIGN KEY (pedido_id)  REFERENCES pedidos(id) ON DELETE CASCADE,
    CONSTRAINT fk_item_produto FOREIGN KEY (produto_id) REFERENCES produtos(id)
) ENGINE=InnoDB;


-- ============================================================
-- DADOS INICIAIS PARA TESTE
-- ============================================================

-- senhas: admin123 (admin) e func123 (funcionario)
INSERT INTO usuarios (nome, email, senha, nivel) VALUES
('Administrador', 'admin@ziggymusic.test', '$2y$10$xBJ2aztcAaMmXI2TSSi0K.UA.CYQa2UKGKKgFXubZHkKwMa0GF6KW', 'admin'),
('Carlos Vendas', 'carlos@ziggymusic.test', '$2y$10$H1ll9c.iwxzfrE1/3vVZD.GXtOkMMU0bU93evn4gWk1SQuqnYCoai', 'funcionario');

-- senha de todos os clientes de teste: 123456
INSERT INTO clientes (nome, email, telefone, cidade, senha) VALUES
('Juliana Martins Costa', 'juliana@email.com', '(31) 98877-1234', 'Belo Horizonte', '$2y$10$NfftazHcZlCHoOYx76Sl5.lJ49K.H0PlbzCp25GfzzI5XMPf4UcB2'),
('Pedro Henrique Lima',  'pedro@email.com',   '(31) 99654-0098', 'Contagem',       '$2y$10$NfftazHcZlCHoOYx76Sl5.lJ49K.H0PlbzCp25GfzzI5XMPf4UcB2'),
('Ana Clara Rocha',      'anaclara@email.com','(11) 97412-5566', 'São Paulo',      '$2y$10$NfftazHcZlCHoOYx76Sl5.lJ49K.H0PlbzCp25GfzzI5XMPf4UcB2');

INSERT INTO categorias (nome, descricao) VALUES
('Violões',        'Violões acústicos, eletroacústicos e de nylon'),
('Guitarras',      'Guitarras elétricas de vários modelos'),
('Contrabaixos',   'Baixos de 4 e 5 cordas'),
('Teclados',       'Teclados e pianos digitais'),
('Baterias',       'Baterias acústicas, eletrônicas e peças avulsas'),
('Acessórios',     'Cordas, palhetas, cabos, capas e afinadores');

INSERT INTO fornecedores (nome, cnpj, telefone, email, cidade) VALUES
('Som Brasil Distribuidora', '12.345.678/0001-90', '(11) 3344-5566', 'vendas@sombrasil.com.br', 'São Paulo'),
('Minas Musical Atacado',    '98.765.432/0001-10', '(31) 3222-1100', 'contato@minasmusical.com.br', 'Belo Horizonte'),
('Ritmo Sul Importados',     '45.678.912/0001-33', '(51) 3011-7788', 'comercial@ritmosul.com.br', 'Porto Alegre');

INSERT INTO produtos (categoria_id, fornecedor_id, nome, marca, descricao, preco, estoque, destaque) VALUES
(1, 1, 'Violão Folk Eletroacústico FX310', 'Yamaha', 'Violão folk com tampo em spruce, captador e afinador embutido. Bom para quem está começando e para tocar em pequenos shows.', 1299.90, 8, 1),
(1, 2, 'Violão Nylon Clássico C40', 'Yamaha', 'Violão de nylon clássico, leve e com som equilibrado. Muito usado em aulas.', 749.00, 12, 0),
(1, 2, 'Violão Aço Estudante GS-1', 'Giannini', 'Violão de aço para iniciantes, braço fino e confortavel.', 459.90, 3, 0),
(2, 1, 'Guitarra Stratocaster Standard', 'Tagima', 'Guitarra modelo strato com 3 captadores single coil e ponte tremolo.', 1890.00, 5, 1),
(2, 3, 'Guitarra Les Paul Special II', 'Epiphone', 'Corpo sólido, dois humbuckers e timbre mais encorpado. Otima para rock.', 2650.00, 2, 1),
(3, 1, 'Contrabaixo Jazz Bass 4 cordas', 'Tagima', 'Baixo 4 cordas modelo jazz bass com dois captadores single.', 1750.00, 4, 0),
(3, 3, 'Contrabaixo Ativo 5 cordas', 'Cort', 'Baixo de 5 cordas com eletrônica ativa e equalização de 3 bandas.', 2980.00, 0, 0),
(4, 2, 'Teclado Arranjador PSR-E373', 'Yamaha', 'Teclado com 61 teclas sensitivas, 622 timbres e função de aprendizado.', 1599.00, 6, 1),
(4, 1, 'Piano Digital P-45', 'Yamaha', 'Piano digital com 88 teclas pesadas, ideal para estudo em casa.', 3899.00, 2, 0),
(5, 3, 'Bateria Acústica Completa 5 peças', 'Michael', 'Kit completo com bumbo 22, caixa, tons, surdo, pratos e banco.', 2799.00, 1, 0),
(5, 3, 'Baqueta 5A Madeira (par)', 'Liverpool', 'Par de baquetas 5A em madeira marfim.', 39.90, 40, 0),
(6, 2, 'Encordoamento Aço 0.10', 'Elixir', 'Jogo de cordas de aço com revestimento, dura mais que cordas comuns.', 89.90, 30, 0),
(6, 2, 'Afinador Clip Digital', 'Cherub', 'Afinador de clip para violão, guitarra, baixo e ukulele.', 59.90, 25, 0),
(6, 1, 'Cabo P10 3 metros', 'Santo Angelo', 'Cabo para instrumento com plugs P10 reforçados.', 69.90, 18, 0),
(6, 1, 'Capa Acolchoada para Violão', 'Avs', 'Capa com espuma de 10mm, alca de mochila e bolso frontal.', 119.00, 10, 0);

-- alguns pedidos ja feitos para o dashboard nao ficar vazio
INSERT INTO pedidos (cliente_id, data_pedido, status, total, observacao) VALUES
(1, '2026-04-11 14:20:00', 'entregue', 1389.80, NULL),
(2, '2026-05-10 09:45:00', 'enviado',  1890.00, 'Entregar no período da tarde'),
(3, '2026-05-18 19:10:00', 'pago',      169.70, NULL),
(1, '2026-06-01 16:30:00', 'pendente', 1599.00, NULL);

INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario) VALUES
(1, 1,  1, 1299.90),
(1, 12, 1,   89.90),
(2, 4,  1, 1890.00),
(3, 13, 1,   59.90),
(3, 14, 1,   69.90),
(3, 11, 1,   39.90),
(4, 8,  1, 1599.00);

UPDATE produtos SET imagem='prod_6b08f5e12a81f.jpeg' WHERE id=1;
UPDATE produtos SET imagem='prod_6b08f605c0ea5.jpeg' WHERE id=2;
UPDATE produtos SET imagem='prod_6b08f61da6c86.jpeg' WHERE id=3;
UPDATE produtos SET imagem='prod_6b08f634a9b29.jpeg' WHERE id=4;
UPDATE produtos SET imagem='prod_6b08f6515c4b8.jpeg' WHERE id=5;
UPDATE produtos SET imagem='prod_6b08f672dfa03.jpeg' WHERE id=6;
UPDATE produtos SET imagem='prod_6b08f6963c823.jpeg' WHERE id=7;
UPDATE produtos SET imagem='prod_6b08f6b07e87b.jpeg' WHERE id=8;
UPDATE produtos SET imagem='prod_6b08f6c5b796d.jpeg' WHERE id=9;
UPDATE produtos SET imagem='prod_6b08f6ea7b4bf.jpeg' WHERE id=10;
UPDATE produtos SET imagem='prod_6b08f7028b855.jpeg' WHERE id=11;
UPDATE produtos SET imagem='prod_6b08f71f2a6bf.jpeg' WHERE id=12;
UPDATE produtos SET imagem='prod_6b08f73a36ecf.jpeg' WHERE id=13;
UPDATE produtos SET imagem='prod_6b08f75f80789.jpeg' WHERE id=14;
UPDATE produtos SET imagem='prod_6b08f778be155.jpeg' WHERE id=15;
INSERT INTO produtos(categoria_id,fornecedor_id,nome,marca,descricao,preco,estoque) VALUES
(2,1,'Nebula Sete Cordas','Ziggy','Escala longa e dois humbuckers',2399,4),
(2,1,'Midnight Semi Hollow','Ziggy','Corpo semiacústico com dois captadores',2199,5),
(6,2,'Amplificador Velvet 30','Ziggy','Combo de 30 watts',799,7),
(6,2,'Pedal Overdrive Gold','Ziggy','Drive com controles de ganho e tom',299,8),
(6,2,'Slide de vidro','Ziggy','Slide para blues',39,12),
(5,3,'Pedal duplo Thunder','Ziggy','Pedal duplo para bumbo',690,4),
(6,2,'Pedal Distorção Riot','Ziggy','Distorção de alto ganho',319,6);
CREATE TABLE anuncios (
id INT AUTO_INCREMENT PRIMARY KEY, cliente_id INT NOT NULL, nome VARCHAR(120) NOT NULL,
preco DECIMAL(10,2) NOT NULL, estado VARCHAR(40) NOT NULL, historia TEXT NOT NULL,
imagem VARCHAR(100) NOT NULL, status ENUM('pendente','publicado','vendido','recusado') DEFAULT 'pendente',
FOREIGN KEY(cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
);
INSERT INTO anuncios(cliente_id,nome,preco,estado,historia,imagem,status) VALUES(1,'Stardust Custom',1800,'Bom','Exemplo fictício. Pintura artesanal inspirada em figurinos de glam rock. Foto ilustrativa.','prod_6b08f634a9b29.jpeg','publicado');
INSERT INTO anuncios(cliente_id,nome,preco,estado,historia,imagem,status) VALUES(1,'Les Paul de turnê',1800,'Bom','Exemplo fictício. Peça autografada pela banda fictícia Luz de Mercúrio. Foto ilustrativa.','prod_6b08f6515c4b8.jpeg','publicado');

USE ziggy;
START TRANSACTION;
UPDATE usuarios SET nome='Freddy Mercury',email='freddy@mercury.com',senha='$2y$10$e1vZqXUjZg718k2AiBxCAuG92tSRG.4C/ykY8HsZnOIDKqXMK4/QS' WHERE email='admin@ziggymusic.test' AND nivel='admin';
UPDATE clientes SET nome='Evandro',email='evandro@ziggymusic.test',senha='$2y$10$76WS4mQV8jafn502E0Uce.dUuTsZ4imiKHZ1Yx1a0EtScyO2LxcHi' WHERE email='juliana@email.com';
UPDATE produtos SET imagem='press-01.webp',descricao='O ataque das cordas de aço abre espaço no meio da banda. O corpo folk dá peso aos acordes, e o captador leva essa batida direto ao palco.' WHERE id=1 AND nome='Violão Folk Eletroacústico FX310';
UPDATE produtos SET imagem='press-02.webp',descricao='Cordas de nylon, toque macio e aquele timbre redondo que deixa cada nota de um dedilhado aparecer.' WHERE id=2 AND nome='Violão Nylon Clássico C40';
UPDATE produtos SET imagem='press-03.webp',descricao='Um violão para deixar fora do estojo. A batida ganha brilho nas cordas de aço, do primeiro acorde ao último bis.' WHERE id=3 AND nome='Violão Aço Estudante GS-1';
UPDATE produtos SET imagem='press-04.webp',descricao='Três singles para passear entre bases cristalinas e solos cortantes. A alavanca põe movimento até na última nota.' WHERE id=4 AND nome='Guitarra Stratocaster Standard';
UPDATE produtos SET imagem='press-05.webp',descricao='Dois humbuckers e corpo sólido fazem os riffs ganharem espessura. Abra o volume para um refrão de arena.' WHERE id=5 AND nome='Guitarra Les Paul Special II';
UPDATE produtos SET imagem='press-06.webp',descricao='Dois captadores dão espaço para escolher entre graves redondos e uma ponte mais mordida. O groove fica nas suas mãos.' WHERE id=6 AND nome='Contrabaixo Jazz Bass 4 cordas';
UPDATE produtos SET imagem='press-07.webp',descricao='A quinta corda estende o repertório para baixo. A equalização ativa ajuda a manter o contorno da linha no meio das guitarras.' WHERE id=7 AND nome='Contrabaixo Ativo 5 cordas';
UPDATE produtos SET imagem='press-08.webp',descricao='As 61 teclas sensitivas acompanham o peso da mão. Experimente uma base de órgão e troque para sintetizador quando entrar o refrão.' WHERE id=8 AND nome='Teclado Arranjador PSR-E373';
UPDATE produtos SET imagem='press-09.webp',descricao='Oitenta e oito teclas pesadas para baladas que começam quase em silêncio e terminam com a banda inteira.' WHERE id=9 AND nome='Piano Digital P-45';
UPDATE produtos SET imagem='press-10.webp',descricao='Cinco peças para montar o coração do palco. O bumbo de 22 polegadas segura a pulsação enquanto os tons conduzem a virada.' WHERE id=10 AND nome='Bateria Acústica Completa 5 peças';
UPDATE produtos SET imagem='press-11.webp',descricao='O par 5A equilibra rebote e controle, da condução suave no prato ao ataque seco na caixa.' WHERE id=11 AND nome='Baqueta 5A Madeira (par)';
UPDATE produtos SET imagem='press-12.webp',descricao='O calibre .010 segura bends cantados e bases com presença. O revestimento ajuda a preservar o brilho entre ensaios.' WHERE id=12 AND nome='Encordoamento Aço 0.10';
UPDATE produtos SET imagem='press-13.webp',descricao='Prenda na ponta do braço e afine pela vibração do instrumento, mesmo com a banda passando o som.' WHERE id=13 AND nome='Afinador Clip Digital';
UPDATE produtos SET imagem='press-14.webp',descricao='Três metros entre você e o amplificador. Os dois plugs P10 acompanham o trajeto do instrumento ao primeiro pedal.' WHERE id=14 AND nome='Cabo P10 3 metros';
UPDATE produtos SET imagem='press-15.webp',descricao='Espuma acolchoada e alças de mochila para levar o violão ao ensaio com as mãos livres.' WHERE id=15 AND nome='Capa Acolchoada para Violão';
UPDATE produtos SET imagem='press-16.webp',descricao='Sete cordas para riffs graves com definição. A dupla de humbuckers dá corpo ao som quando a distorção entra.' WHERE id=16 AND nome='Nebula Sete Cordas';
UPDATE produtos SET imagem='press-17.webp',descricao='Caixa semiacústica e dois captadores para acordes abertos e frases de blues que respiram entre uma nota e outra.' WHERE id=17 AND nome='Midnight Semi Hollow';
UPDATE produtos SET imagem='press-18.webp',descricao='Um combo de 30 watts para encontrar o ponto entre som limpo e saturação sem carregar uma torre de caixas.' WHERE id=18 AND nome='Amplificador Velvet 30';
UPDATE produtos SET imagem='press-19.webp',descricao='Um giro no ganho arredonda o ataque. Abra o tom para um solo que atravessa a mistura das guitarras.' WHERE id=19 AND nome='Pedal Overdrive Gold';
UPDATE produtos SET imagem='press-20.webp',descricao='Deslize o vidro pelas cordas para ligar as notas sem degraus. O vibrato fica por conta do pulso.' WHERE id=20 AND nome='Slide de vidro';
UPDATE produtos SET imagem='press-21.webp',descricao='Dois batedores dividem o mesmo bumbo para criar sequências rápidas e acentos alternados com os pés.' WHERE id=21 AND nome='Pedal duplo Thunder';
UPDATE produtos SET imagem='press-22.webp',descricao='Distorção de alto ganho para power chords densos. Sustente a última nota e deixe o feedback encerrar a faixa.' WHERE id=22 AND nome='Pedal Distorção Riot';
UPDATE anuncios SET nome='Honeyburst · Tributo a Jimmy Page',historia='O verniz cor de mel pega a luz como âmbar, e a dupla de humbuckers pede riffs enormes. Uma Les Paul no espírito dos grandes shows do Zeppelin, feita para aquele instante em que a banda para e a guitarra fica sozinha.',imagem='press-23.webp' WHERE id=1 AND nome='Stardust Custom';
UPDATE anuncios SET nome='Black Rose · Tributo a Axl Rose',historia='Preto de piano, arabescos dourados e seis cordas prontas para uma balada de estádio. A homenagem ao universo de Axl Rose começa no dedilhado quase sussurrado e termina com o refrão cantado a plenos pulmões.',imagem='press-24.webp' WHERE id=2 AND nome='Les Paul de turnê';
COMMIT;
