CREATE DATABASE IF NOT EXISTS sistema_login
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sistema_login;

-- Módulo 2: DDL

CREATE TABLE IF NOT EXISTS usuarios (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome      VARCHAR(120) NOT NULL,
  email     VARCHAR(180) NOT NULL UNIQUE,
  senha     VARCHAR(255) NOT NULL,
  tipo      VARCHAR(20)  NOT NULL DEFAULT 'cliente',
  criado_em TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Se o banco já existe, execute este ALTER TABLE manualmente:
-- ALTER TABLE usuarios ADD COLUMN tipo VARCHAR(20) NOT NULL DEFAULT 'cliente';

CREATE TABLE IF NOT EXISTS categorias (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(80)  NOT NULL UNIQUE,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS fornecedores (
  id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome     VARCHAR(120) NOT NULL,
  telefone VARCHAR(20)  DEFAULT NULL,
  email    VARCHAR(180) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS produtos (
  id             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  nome           VARCHAR(120)  NOT NULL,
  preco          DECIMAL(10,2) NOT NULL,
  estoque_atual  INT           NOT NULL DEFAULT 0,
  estoque_minimo INT           NOT NULL DEFAULT 5,
  id_categoria   INT UNSIGNED  DEFAULT NULL,
  id_fornecedor  INT UNSIGNED  DEFAULT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (id_categoria)  REFERENCES categorias  (id) ON DELETE SET NULL,
  FOREIGN KEY (id_fornecedor) REFERENCES fornecedores (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS movimentacoes (
  id            INT UNSIGNED             NOT NULL AUTO_INCREMENT,
  id_produto    INT UNSIGNED             NOT NULL,
  tipo          ENUM('ENTRADA', 'SAIDA') NOT NULL,
  quantidade    INT                      NOT NULL,
  motivo        VARCHAR(150)             DEFAULT NULL,
  registrado_em TIMESTAMP                NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (id_produto) REFERENCES produtos (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Módulo 3: DML

INSERT INTO categorias (nome) VALUES ('Bolos'), ('Docinhos'), ('Cupcakes');

INSERT INTO fornecedores (nome, telefone, email) VALUES
  ('Doce Receita Ltda.', '(81) 99999-1111', 'contato@docereceia.com'),
  ('Confeitaria Bela',   '(81) 99999-2222', 'bela@confeitaria.com');

INSERT INTO produtos (nome, preco, estoque_atual, estoque_minimo, id_categoria, id_fornecedor) VALUES
  ('Bolo de Milho Lilás',      5.00, 20, 5,  1, 1),
  ('Docinho Especial Coração', 5.00, 50, 10, 2, 2),
  ('Docinho Especial Cereja',  5.00, 45, 10, 2, 2),
  ('Docinho Especial Listras', 5.00, 30, 10, 2, 1);

SELECT nome, estoque_atual FROM produtos WHERE estoque_atual <= estoque_minimo;

-- Módulo 4: Movimentações

INSERT INTO movimentacoes (id_produto, tipo, quantidade, motivo) VALUES
  (1, 'ENTRADA', 50, 'Recebimento de fornecedor');

UPDATE produtos SET estoque_atual = estoque_atual + 50 WHERE id = 1;

INSERT INTO movimentacoes (id_produto, tipo, quantidade, motivo) VALUES
  (1, 'SAIDA', 30, 'Venda no balcão');

UPDATE produtos SET estoque_atual = estoque_atual - 30 WHERE id = 1;

-- PDV: Tabela de vendas
CREATE TABLE IF NOT EXISTS vendas (
  id         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  total      DECIMAL(10,2) NOT NULL,
  pagamento  VARCHAR(20)   NOT NULL DEFAULT 'nao_informado',
  troco      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  data_venda DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- PDV: Tabela de itens de cada venda
CREATE TABLE IF NOT EXISTS itens_venda (
  id              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  venda_id        INT UNSIGNED  NOT NULL,
  produto_id      INT UNSIGNED  NOT NULL,
  nome_produto    VARCHAR(120)  NOT NULL,
  quantidade      INT           NOT NULL,
  preco_unitario  DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (venda_id)   REFERENCES vendas   (id) ON DELETE CASCADE,
  FOREIGN KEY (produto_id) REFERENCES produtos  (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
